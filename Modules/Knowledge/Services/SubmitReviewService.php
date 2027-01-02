<?php

namespace Modules\Knowledge\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Knowledge\Models\Article;
use Modules\Knowledge\Models\Review;
use Modules\Knowledge\Policies\ArticlePolicy;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SubmitReviewService
{
    public function __construct(
        private KnowledgeScope $scope,
        private ArticlePolicy $policy,
        private TopicService $topics,
        private SourceSpans $spans,
        private AuditWriter $audit,
    ) {}

    // $number là số phiên bản người gửi đang xem trên màn hình.
    public function submit(User $user, int $articleId, int $number, string $requestKey): Review
    {
        $scope = $this->scope->key($user);
        abort_unless($this->policy->create($user, null), 403);
        $own = fn () => Article::where(['scope_key' => $scope, 'author_id' => $user->id]);

        return DB::transaction(function () use ($user, $scope, $articleId, $number, $requestKey, $own) {
            // Khóa chủ đề trước, bài sau: cùng thứ tự với ArticleService để tránh deadlock.
            $topicId = (int) $own()->findOrFail($articleId)->topic_id;
            $this->topics->lockWritable($user, $topicId);
            $article = $own()->where('topic_id', $topicId)->lockForUpdate()->findOrFail($articleId);

            $version = $article->versions()->orderByDesc('version_number')->firstOrFail();
            abort_unless($this->spans->readable($user, $version->context ?? []), 404);
            if ($number !== (int) $version->version_number) {
                throw new ConflictHttpException('Bài đã có phiên bản mới. Hãy tải lại rồi gửi.');
            }

            $review = Review::where('version_id', $version->id)->first();
            if ($review && $article->status === 'pending') {
                return $review; // Gửi lặp
            }
            if ($review || $article->status !== 'draft') {
                throw new ConflictHttpException('Phiên bản này không gửi duyệt được. Hãy sửa bài rồi gửi lại.');
            }

            $review = Review::create([
                'article_id' => $article->id, 'version_id' => $version->id,
                'submitted_by' => $user->id, 'request_key' => strtolower($requestKey),
                'submitted_at' => now('UTC'),
            ]);
            $article->update(['status' => 'pending']);
            $this->audit->record($user, $scope, 'article.submitted', $article->id, strtolower($requestKey));

            return $review;
        }, 3);
    }

    // Người có quyền duyệt thấy cả đơn vị, tác giả chỉ thấy bài mình gửi.
    public function pending(User $user): Collection
    {
        $scope = $this->scope->key($user);
        $reviewer = $this->scope->has($user, 'knowledge.articles.review');
        abort_unless($reviewer || $this->scope->has($user, 'knowledge.articles.create'), 403);

        return Review::query()
            ->whereNull('decision')
            ->whereHas('article', fn ($q) => $q->where('scope_key', $scope)->where('status', 'pending'))
            ->when(! $reviewer, fn ($q) => $q->where('submitted_by', $user->id))
            ->with('version')
            ->orderBy('submitted_at')
            ->get()
            ->filter(fn (Review $r) => $this->spans->readable($user, $r->version->context ?? []))
            ->values();
    }
}

<?php

require __DIR__.'/bootstrap.php';

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Knowledge\Database\Seeders\KnowledgePermissionSeeder;
use Modules\Knowledge\Services\ArticleService;
use Modules\Knowledge\Services\SubmitReviewService;
use Modules\Knowledge\Services\TopicService;
use Spatie\Permission\Models\Permission;

// Mọi dữ liệu được rollback ở cuối.
DB::beginTransaction();
try {
    (new KnowledgePermissionSeeder)->run();
    foreach (['access Knowledge', 'knowledge.articles.review'] as $name) {
        Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
    }
    $author = User::firstOrCreate(['email' => 'e.author@erp.test'], ['name' => 'Test', 'password' => Str::random(32)]);
    $author->givePermissionTo('access Knowledge', 'knowledge.topics.create', 'knowledge.articles.create');

    $topic = app(TopicService::class)->create($author, ['name' => 'Test duyệt '.Str::random(6), 'idempotency_key' => (string) Str::uuid()]);
    $articles = app(ArticleService::class);
    $data = ['topic_id' => $topic->id, 'title' => 'Bài gửi duyệt', 'content' => 'Nội dung', 'idempotency_key' => (string) Str::uuid()];
    $article = $articles->createDraft($author, $data);
    $reviews = app(SubmitReviewService::class);

    try {
        $reviews->submit($author, $article->id, 2, (string) Str::uuid());
        verify(false, 'chặn gửi sai phiên bản');
    } catch (Symfony\Component\HttpKernel\Exception\ConflictHttpException) {
        verify(true, 'chặn gửi sai phiên bản');
    }

    $key = (string) Str::uuid();
    $first = $reviews->submit($author, $article->id, 1, $key);
    $second = $reviews->submit($author, $article->id, 1, $key);
    verify($first->id === $second->id && DB::table('knowledge_reviews')->where('article_id', $article->id)->count() === 1, 'gửi hai lần chỉ một yêu cầu');
    verify((int) $first->version_id === (int) $article->versions()->value('id'), 'ghi đúng phiên bản đã gửi');
    verify($article->fresh()->status === 'pending', 'bài chuyển sang chờ duyệt');
    verify(DB::table('knowledge_audits')->where(['event' => 'article.submitted', 'subject_id' => $article->id])->count() === 1, 'một dòng nhật ký');
    verify($reviews->pending($author)->contains('id', $first->id), 'có trong danh sách chờ duyệt');
} finally {
    DB::rollBack();
}

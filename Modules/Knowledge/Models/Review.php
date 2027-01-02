<?php

namespace Modules\Knowledge\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    public $timestamps = false;

    protected $table = 'knowledge_reviews';

    protected $fillable = ['article_id', 'version_id', 'submitted_by', 'request_key', 'submitted_at'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(ArticleVersion::class, 'version_id');
    }
}

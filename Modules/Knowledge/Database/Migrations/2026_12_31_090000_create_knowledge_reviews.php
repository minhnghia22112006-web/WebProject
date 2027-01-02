<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('knowledge_articles');
            $table->foreignId('version_id')->constrained('knowledge_article_versions');
            $table->foreignId('submitted_by')->constrained('users');
            $table->uuid('request_key');
            $table->timestamp('submitted_at')->useCurrent();
            // Người duyệt điền các cột dưới. Null là đang chờ.
            $table->string('decision', 24)->nullable();
            $table->foreignId('reviewer_id')->nullable()->constrained('users');
            $table->text('comment')->nullable();
            $table->timestamp('decided_at')->nullable();

            // Mỗi phiên bản chỉ có một yêu cầu duyệt.
            $table->unique('version_id', 'knw_rev_ver_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_reviews');
    }
};

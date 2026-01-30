<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. تحسين جدول المشاركات ليدعم الخوارزمية (الترتيب والتصفية)
        Schema::table('shares', function (Blueprint $table) {
            // فهرس يجمع المعرفات مع تاريخ الإنشاء لسرعة الـ ORDER BY
            $table->index(['id', 'user_id', 'post_id', 'created_at'], 'idx_shares_algo_performance');
        });

        // 2. تحسين جدول المشاهدات (حرج جداً لمنع تكرار المحتوى)
        Schema::table('post_views', function (Blueprint $table) {
            // فهرس يساعد في عملية التصفية (whereNotIn)
            $table->index(['user_id', 'share_id', 'post_id'], 'idx_user_views_lookup');
        });

        // 3. تحسين جدول الحظر (لتسريع استثناء المستخدمين)
        Schema::table('blocks', function (Blueprint $table) {
            $table->index(['blocker_id', 'blocked_id'], 'idx_blocks_bidirectional');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('shares', function (Blueprint $table) {
            $table->dropIndex('idx_shares_algo_performance');
        });

        Schema::table('post_views', function (Blueprint $table) {
            $table->dropIndex('idx_user_views_lookup');
        });

        Schema::table('blocks', function (Blueprint $table) {
            $table->dropIndex('idx_blocks_bidirectional');
        });
    }
};

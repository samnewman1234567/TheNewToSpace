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
        // جدول التعليقات
    Schema::table('comments', function (Blueprint $table) {
        // نستخدم try-catch أو نغير اسم الفهرس لضمان عدم التكرار
        $table->index(['post_id', 'parent_id', 'created_at'], 'idx_comments_optimized_v2');
    });

    // جدول المتابعات
    Schema::table('follows', function (Blueprint $table) {
        // إذا كان الفهرس الافتراضي موجوداً، سننشئ واحداً بأسماء مخصصة جداً
        $table->index(['follower_id', 'followed_id'], 'idx_follows_custom_path_a');
        $table->index(['followed_id', 'follower_id'], 'idx_follows_custom_path_b');
    });

    // جدول المستخدمين
    Schema::table('users', function (Blueprint $table) {
        $table->index('name', 'idx_users_name_search_v2');
    });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('comments', function (Blueprint $table) {
        $table->dropIndex('idx_comments_optimized_v2');
    });
    Schema::table('follows', function (Blueprint $table) {
        $table->dropIndex('idx_follows_custom_path_a');
        $table->dropIndex('idx_follows_custom_path_b');
    });
    Schema::table('users', function (Blueprint $table) {
        $table->dropIndex('idx_users_name_search_v2');
    });
    }
};

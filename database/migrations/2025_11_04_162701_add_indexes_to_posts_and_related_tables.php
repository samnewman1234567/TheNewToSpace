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
        
         Schema::table('posts', function (Blueprint $table) {
            $table->index('user_id', 'idx_posts_user_id');
            $table->index('created_at', 'idx_posts_created_at');
        });

        Schema::table('follows', function (Blueprint $table) {
            $table->index(['follower_id', 'followed_id'], 'idx_follows_follower_followed');
        });

        Schema::table('user_interactions', function (Blueprint $table) {
            $table->index(['user_id', 'target_user_id'], 'idx_user_interactions_user_target');
            $table->index('target_user_id', 'idx_user_interactions_target_user');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('is_private', 'idx_users_is_private');
        });

        Schema::table('likes', function (Blueprint $table) {
            $table->index(['likeable_id', 'likeable_type'], 'idx_likes_likeable');
            $table->index(['user_id', 'likeable_id', 'likeable_type'], 'idx_likes_user_likeable');
        });

        Schema::table('shares', function (Blueprint $table) {
            $table->index(['user_id', 'post_id'], 'idx_shares_user_post');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
         Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex('idx_posts_user_id');
            $table->dropIndex('idx_posts_created_at');
        });

        Schema::table('follows', function (Blueprint $table) {
            $table->dropIndex('idx_follows_follower_followed');
        });

        Schema::table('user_interactions', function (Blueprint $table) {
            $table->dropIndex('idx_user_interactions_user_target');
            $table->dropIndex('idx_user_interactions_target_user');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_is_private');
        });

        Schema::table('likes', function (Blueprint $table) {
            $table->dropIndex('idx_likes_likeable');
            $table->dropIndex('idx_likes_user_likeable');
        });

        Schema::table('shares', function (Blueprint $table) {
            $table->dropIndex('idx_shares_user_post');
        });
    }
};

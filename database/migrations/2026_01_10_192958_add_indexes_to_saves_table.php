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
        Schema::table('saves', function (Blueprint $table) {
        // فهرس مركب للبحث عن محفوظات المستخدم وترتيبها زمنياً في خطوة واحدة
        $table->index(['user_id', 'created_at'], 'idx_saves_user_created');
        
        // فهرس للـ post_id لتسريع عمليات التحقق "هل هذا المنشور محفوظ؟"
        $table->index('post_id', 'idx_saves_post_id');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('saves', function (Blueprint $table) {
        $table->dropIndex('idx_saves_user_created');
        $table->dropIndex('idx_saves_post_id');
    });
    }
};

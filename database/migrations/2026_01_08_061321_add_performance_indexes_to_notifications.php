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
    public function up(): void
    {
        // تحسين جدول طلبات المتابعة
    Schema::table('follow_requests', function (Blueprint $table) {
        // الفهرس يجمع الحقول التي نستخدمها في البحث والترتيب
        $table->index(['receiver_id', 'status', 'created_at'], 'idx_requests_performance');
    });

    // تحسين جدول الإشعارات
    Schema::table('notifications', function (Blueprint $table) {
        // الفهرس يجمع صاحب الإشعار مع تاريخ الإنشاء لسرعة الترتيب
        $table->index(['notifiable_id', 'notifiable_type', 'created_at'], 'idx_notifications_performance');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('follow_requests', function (Blueprint $table) {
        $table->dropIndex('idx_requests_performance');
    });

    Schema::table('notifications', function (Blueprint $table) {
        $table->dropIndex('idx_notifications_performance');
    });
    }
};

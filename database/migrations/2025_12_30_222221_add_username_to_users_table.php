<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
    Schema::table('users', function (Blueprint $table) {
        // 1. نضيف العمود ونسمح بقيمة فارغة مؤقتاً
        $table->string('username')->nullable()->after('name');
    });

    // 2. كود برمجي سريع لملء أسماء المستخدمين القدامى بناءً على إيميلاتهم مثلاً
    $users = DB::table('users')->get();
    foreach ($users as $user) {
        $username = strstr($user->email, '@', true) . '_' . $user->id;
        DB::table('users')->where('id', $user->id)->update(['username' => $username]);
    }

    // 3. الآن نجعل العمود فريد وغير قابل للمسح (Unique & Not Null)
    Schema::table('users', function (Blueprint $table) {
        $table->string('username')->unique()->change();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
};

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
    Schema::create('user_interactions', function (Blueprint $table) {
        $table->id();

        // المستخدم الذي قام بالتفاعل
        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');

        // المستخدم الذي تم التفاعل معه
        $table->foreignId('target_user_id')
              ->constrained('users')
              ->onDelete('cascade');

        // النقاط
        $table->float('score')->default(0);

        $table->timestamps();

        // منع التكرار
        $table->unique(['user_id', 'target_user_id']);
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_interactions');
    }
};

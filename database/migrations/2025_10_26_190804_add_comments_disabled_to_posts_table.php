<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('comments_disabled')->default(false);
        });
    }

   
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('comments_disabled');
        });
    }
};

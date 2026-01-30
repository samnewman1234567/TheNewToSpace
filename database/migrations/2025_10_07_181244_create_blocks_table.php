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
        Schema::create('blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId("blocker_id")->constrained("users")->onDelete("cascade");
            $table->foreignId("blocked_id")->constrained("users")->onDelete("cascade");
            $table->timestamps();

            $table->index(['blocker_id' , 'blocked_id']);  // منع التكرار
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blocks');
    }
};

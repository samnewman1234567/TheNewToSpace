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
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // polymorphic fields
            $table->unsignedBigInteger('likeable_id');
            $table->string('likeable_type');

            $table->timestamps();

            $table->unique(['user_id', 'likeable_id', 'likeable_type']); // ضمان لايك واحد لكل مستخدم لكل عنصر
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('likes');
    }
};

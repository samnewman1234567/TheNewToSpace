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
      
        Schema::create('reports', function (Blueprint $table) {
    $table->id();

    $table->foreignId('reporter_id')
          ->constrained('users')
          ->cascadeOnDelete();

    $table->unsignedBigInteger('reportable_id');
    $table->string('reportable_type');

    $table->string('reason');
    $table->text('details')->nullable();

    $table->enum('status', ['pending', 'reviewed', 'resolved', 'rejected'])
          ->default('pending');

    $table->foreignId('reviewed_by')
          ->nullable()
          ->constrained('users');

    $table->timestamp('reviewed_at')->nullable();
    $table->timestamps();

    $table->unique(
        ['reporter_id', 'reportable_id', 'reportable_type'],
        'unique_user_report'
    );
});


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reports');
    }
};

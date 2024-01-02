<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {

            $table->id();
            // to link many tasks with one Subject
            $table->unsignedBigInteger('subject_id');
            // added fields
            $table->string('name')->required()->min(5);
            $table->text('description')->required();
            $table->integer('points')->required();
            $table->timestamp('deadline')->nullable(); // Added deadline column
            $table->timestamps();
            // the subject id field refrenses the id field on the subject table and if subject is deleted, delete its tasks as well
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

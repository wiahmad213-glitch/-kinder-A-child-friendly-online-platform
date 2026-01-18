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
        Schema::create('episode_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained('program_episodes')->cascadeOnDelete();
            $table->string('question');
            $table->string('image')->nullable();
            $table->enum('choice_types', ['text', 'images']);
            $table->text('choices');
            $table->string('correct_answer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('episode_exercises');
    }
};

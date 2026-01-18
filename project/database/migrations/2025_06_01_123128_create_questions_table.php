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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id')->constrained('question_types')->cascadeOnDelete();
            $table->enum('type', ['text', 'choice_img', 'choice_text']);
            $table->string('question');
            $table->text('choices')->nullable();
            $table->text('good_answers')->nullable();
            $table->text('bad_answers')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};

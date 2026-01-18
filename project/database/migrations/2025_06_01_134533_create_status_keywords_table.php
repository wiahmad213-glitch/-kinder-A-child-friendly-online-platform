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
        Schema::create('status_keywords', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained('statuses')->cascadeOnDelete();
            $table->foreignId('key_id')->constrained('keywords')->cascadeOnDelete();
            $table->string('desc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_keywords');
    }
};

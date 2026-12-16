<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('jenis', 10);
            $table->unsignedTinyInteger('attempt_number');
            $table->unsignedSmallInteger('score');
            $table->unsignedSmallInteger('max_score');
            $table->json('answers');
            $table->json('question_order');
            $table->timestamps();

            $table->unique(['user_id', 'jenis', 'attempt_number']);
            $table->index(['user_id', 'jenis', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_attempts');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * In-progress quiz attempts. Kept apart from `attempts` on purpose:
     * Filament only reads submitted attempts, so drafts never reach the admin panel.
     */
    public function up(): void
    {
        Schema::create('attempt_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')
                ->constrained('quizzes')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->json('answers');
            $table->unsignedInteger('current_question')->default(0);
            $table->timestamp('started_at');
            $table->timestamps();

            $table->unique(['user_id', 'quiz_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_drafts');
    }
};

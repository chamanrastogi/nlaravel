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
        Schema::create('user_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_attempt_id')->constrained('user_attempts');
            $table->foreignId('question_id')->constrained('questions');
            $table->integer('selected_option')->nullable()->unsigned();
            $table->boolean('is_correct');
            $table->boolean('is_skipped')->default(false);
            $table->decimal('marks_awarded', 8, 2);
            $table->timestamp('answered_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_answers');
    }
};

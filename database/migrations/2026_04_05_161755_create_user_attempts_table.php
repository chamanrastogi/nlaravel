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
        Schema::create('user_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('topic_id')->constrained('topics');
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->integer('time_taken_seconds')->unsigned();
            $table->integer('total_questions')->unsigned();
            $table->integer('attempted_questions')->unsigned()->default(0);
            $table->integer('correct_answers')->unsigned()->default(0);
            $table->integer('wrong_answers')->unsigned()->default(0);
            $table->integer('skipped_answers')->unsigned()->default(0);
            $table->decimal('total_marks', 8, 2);
            $table->decimal('obtained_marks', 8, 2)->default(0);
            $table->decimal('percentage', 8, 2)->default(0);
            $table->string('result_status', 20);
            $table->string('status', 20)->default('in_progress');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_attempts');
    }
};

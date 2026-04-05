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
            $table->foreignId('topic_id')->constrained('topics');
            $table->foreignId('que_type_id')->constrained('que_types');
            $table->string('image', 255)->nullable();
            $table->decimal('marks', 8, 2);
            $table->decimal('negative_marks', 8, 2)->default(0);
            $table->integer('correct_option')->nullable()->unsigned();
            $table->boolean('shuffle_options')->default(false);
            $table->string('difficulty', 50)->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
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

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
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->unique();
            $table->foreignId('series_id')->constrained('series');
            $table->string('slug', 255)->unique();
            $table->integer('duration_minutes')->unsigned();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->decimal('passing_marks', 8, 2)->nullable();
            $table->integer('total_questions')->nullable()->unsigned();
            $table->boolean('calculator')->default(false);
            $table->boolean('show_result')->default(true);
            $table->boolean('show_solution')->default(true);
            $table->boolean('shuffle_questions')->default(false);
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
        Schema::dropIfExists('topics');
    }
};

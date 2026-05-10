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
            $table->id('id');
            $table->integer('topic_id');
            $table->integer('que_type_id');
            $table->string('name');
            $table->string('image');
            $table->mediumText('text')->nullable();
            $table->integer('marks');
            $table->string('ans1',500);
            $table->string('ans2');
            $table->string('ans3');
            $table->string('ans4');
            $table->string('rt')->nullable();
            $table->string('rt1')->nullable();
            $table->string('rt2')->nullable();
            $table->text('solution')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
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

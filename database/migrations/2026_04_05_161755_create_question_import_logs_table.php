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
        Schema::create('question_import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('file_name', 255);
            $table->integer('total_rows')->unsigned();
            $table->integer('success_count')->unsigned()->default(0);
            $table->integer('error_count')->unsigned()->default(0);
            $table->text('errors')->nullable();
            $table->string('status', 20)->default('completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_import_logs');
    }
};

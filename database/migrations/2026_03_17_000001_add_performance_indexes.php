<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index('username');
            $table->index('role');
            $table->index('status');
        });

        Schema::table('image_presets', function (Blueprint $table) {
            $table->index('name');
            $table->index('status');
        });

        Schema::table('permissions', function (Blueprint $table) {
            $table->index('group_name');
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropIndex(['group_name']);
        });

        Schema::table('image_presets', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['status']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['username']);
            $table->dropIndex(['role']);
            $table->dropIndex(['status']);
        });
    }
};

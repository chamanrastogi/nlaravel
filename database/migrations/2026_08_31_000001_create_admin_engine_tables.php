<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_modules', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->string('table');
            $table->string('model');
            $table->string('primary_key')->default('id');
            $table->json('fields')->nullable();
            $table->json('relationships')->nullable();
            $table->json('searchable')->nullable();
            $table->json('sortable')->nullable();
            $table->json('filterable')->nullable();
            $table->json('permissions')->nullable();
            $table->json('meta')->nullable();
            $table->unsignedInteger('per_page')->default(20);
            $table->boolean('soft_deletes')->default(false);
            $table->boolean('timestamps_table')->default(false)->comment('Whether the resource table uses timestamps');
            $table->boolean('is_detected')->default(true);
            $table->boolean('is_disabled')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->timestamps();
        });

        Schema::create('admin_menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->nullable()->constrained('admin_modules')->nullOnDelete();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('label');
            $table->string('route')->nullable();
            $table->string('resource')->nullable();
            $table->string('icon')->nullable();
            $table->string('permission')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action');
            $table->string('resource')->nullable();
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['resource', 'model_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activity_logs');
        Schema::dropIfExists('admin_menu_items');
        Schema::dropIfExists('admin_modules');
    }
};

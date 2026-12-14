<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_users', function (Blueprint $table) {
            $table->id();
            $table->string('google_id')->nullable()->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role', 20);
            $table->string('staff_username')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('portal_login_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portal_user_id')->nullable()->constrained('portal_users')->nullOnDelete();
            $table->string('email');
            $table->string('name')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('logged_in_at');
        });

        Schema::create('portal_user_categories', function (Blueprint $table) {
            $table->foreignId('portal_user_id')->constrained('portal_users')->cascadeOnDelete();
            $table->unsignedInteger('category_id');
            $table->primary(['portal_user_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_user_categories');
        Schema::dropIfExists('portal_login_logs');
        Schema::dropIfExists('portal_users');
    }
};

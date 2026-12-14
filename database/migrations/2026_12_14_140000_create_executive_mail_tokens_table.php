<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('executive_mail_tokens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->string('username', 50);
            $table->char('token_hash', 64)->unique();
            $table->char('browser_hash', 64)->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index('complaint_id');
            $table->index('username');
            $table->index('browser_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('executive_mail_tokens');
    }
};

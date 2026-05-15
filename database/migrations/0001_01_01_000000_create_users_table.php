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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('phone_num', 30)->unique();
            $table->string('email', 255)->nullable()->unique();
            $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('inactive');
            $table->string('password', 255);
            $table->date('birthday')->nullable();
            $table->string('location', 255)->nullable();
            $table->boolean('is_ready')->default(false);
            $table->string('img_path');
            $table->rememberToken();
            $table->timestamps();

            $table->index('blood_type');
            $table->index('status');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions'); 
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('donations'); 
        Schema::dropIfExists('banned');    
        Schema::dropIfExists('users');
    }
};

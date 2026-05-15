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
        Schema::create('banneds', function (Blueprint $table) {
                 $table->id();
            $table->foreignId('user_id')->unique()->constrained('Users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('reason', 512)->nullable();
            $table->foreignId('banned_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
            $table->dateTime('banned_at')->useCurrent();
            $table->timestamps();

            $table->index('banned_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banneds');
    }
};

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
        Schema::create('blood_inventories', function (Blueprint $table) {
             $table->id();
            $table->foreignId('donation_id')->constrained('donations')->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('donation_date')->useCurrent();
            $table->enum('blood_type', ['A+','A-','B+','B-','AB+','AB-','O+','O-']);
            $table->smallInteger('qty_units');
            $table->enum('status', ['collected','testing','rejected','stored','disposed'])->default('collected');
            $table->text('notes')->nullable();
            $table->date('ex_date');
            $table->timestamps();
            $table->foreignId('added_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
            $table->index('donation_id');
            $table->index('status');
            $table->index('donation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_inventories');
    }
};

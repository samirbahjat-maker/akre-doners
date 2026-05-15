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
        Schema::create('recipients', function (Blueprint $table) {
             $table->id();
            $table->string('name', 255);
            $table->enum('blood_type', ['A+','A-','B+','B-','AB+','AB-','O+','O-']);
            $table->foreignId('hospital')->nullable()->constrained('Hospitals')->cascadeOnUpdate()->nullOnDelete();
            $table->dateTime('request_date')->useCurrent();
            $table->smallInteger('qty_units_needed');
            $table->enum('status', ['requested','accepted','fulfilled','denied','cancelled'])->default('requested');
            $table->enum('request_type', ['Dialysis','Surgery','Thalassemia','Emergency','others'])->default('others');
            $table->foreignId('accepted_by')->nullable()->constrained('Admins')->cascadeOnUpdate()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('hospital');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipients');
    }
};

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
        Schema::create('transfusions', function (Blueprint $table) {
           $table->id();
            $table->foreignId('recipient_id')->constrained('recipients')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('inventory_id')->nullable()->constrained('blood_inventories')->cascadeOnUpdate()->nullOnDelete();
            $table->enum('blood_type', ['A+','A-','B+','B-','AB+','AB-','O+','O-']);
            $table->smallInteger('qty_units');
            $table->dateTime('transfused_at')->useCurrent();
            $table->foreignId('performed_by')->nullable()->constrained('admins')->cascadeOnUpdate()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('recipient_id');
            $table->index('inventory_id');
            $table->index('transfused_at');;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfusions');
    }
};

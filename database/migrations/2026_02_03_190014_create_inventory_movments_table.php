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
        Schema::create('inventory__movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('Blood_inventories')->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('movement_type', ['incoming', 'outgoing', 'adjustment']);
            $table->smallInteger('qty_units');
            $table->string('related_entity_type', 50)->nullable();
            $table->unsignedBigInteger('related_entity_id')->nullable();
            $table->foreignId('performed_by')->nullable()->constrained('Admins')->cascadeOnUpdate()->nullOnDelete();
            $table->dateTime('performed_at')->useCurrent();
            $table->text('notes')->nullable();

            $table->index('inventory_id');
            $table->index('performed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory__movements');
    }
};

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
        Schema::create('rental_details', function (Blueprint $table) {
            $table->id('idDetail');
            $table->foreignId('rental_id')->constrained('rentals', 'idRental')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipments', 'idEquipment')->restrictOnDelete();
            $table->integer('jumlah');
            $table->decimal('hargaSewaSatuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_details');
    }
};


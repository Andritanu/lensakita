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
        Schema::create('payments', function (Blueprint $table) {
            $table->id('idPayment');
            $table->foreignId('rental_id')->constrained('rentals', 'idRental')->cascadeOnDelete();
            $table->enum('metode', ['Tunai', 'QRIS', 'TransferBank']);
            $table->decimal('jumlahDibayar', 12, 2)->default(0);
            $table->date('tanggalPembayaran');
            $table->enum('statusPembayaran', ['BelumBayar', 'Lunas'])->default('BelumBayar');
            $table->boolean('terverifikasi')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};


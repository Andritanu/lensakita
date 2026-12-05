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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id('idRental');
            $table->foreignId('customer_id')->constrained('customers', 'idCustomer')->cascadeOnDelete();
            $table->date('tanggalMulai');
            $table->date('tanggalSelesai');
            $table->decimal('totalBiaya', 12, 2)->default(0);
            $table->enum('statusPenyewaan', ['Dipesan', 'Disewa', 'Dikembalikan', 'Selesai'])->default('Dipesan');
            $table->enum('keputusanPengajuan', ['Menunggu', 'Disetujui', 'Ditolak'])->default('Menunggu');
            $table->string('alasanPenolakan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};


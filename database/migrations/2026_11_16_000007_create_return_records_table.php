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
        Schema::create('return_records', function (Blueprint $table) {
            $table->id('idReturn');
            $table->foreignId('rental_id')->constrained('rentals', 'idRental')->cascadeOnDelete();
            $table->date('tanggalKembaliAktual');
            $table->enum('kondisiAlat', ['Baik', 'Rusak']);
            $table->string('keteranganKondisi')->nullable();
            $table->boolean('terlambat')->default(false);
            $table->integer('selisihHariTerlambat')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_records');
    }
};


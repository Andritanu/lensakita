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
        Schema::create('fines', function (Blueprint $table) {
            $table->id('idFine');
            $table->foreignId('return_record_id')->constrained('return_records', 'idReturn')->cascadeOnDelete();
            $table->enum('jenisDenda', ['Keterlambatan', 'Kerusakan']);
            $table->decimal('jumlahDenda', 12, 2);
            $table->string('alasan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};


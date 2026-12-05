@extends('layouts.app')

@section('title', 'Detail Penyewaan #' . $rental->idRental . ' - LensaKita')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('pelanggan.dashboard') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Riwayat Saya
        </a>
        <span class="text-xs text-gray-400">ID Transaksi: #LK-{{ str_pad($rental->idRental, 4, '0', STR_PAD_LEFT) }}</span>
    </div>

    <!-- Rental Overview Card -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-gray-100 gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Rincian Sewa</span>
                <h1 class="text-xl font-bold text-gray-900 mt-1">Sewa Kamera & Perlengkapan</h1>
                <p class="text-xs text-gray-500">Penyewa: <strong>{{ $rental->customer->nama }}</strong> (Kode: {{ $rental->customer->user->namaPengguna }})</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                    Status: {{ $rental->statusPenyewaan }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                    Pengajuan: {{ $rental->keputusanPengajuan }}
                </span>
            </div>
        </div>

        <!-- Schedule & Summary Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 bg-gray-50 rounded-xl">
                <span class="text-[10px] uppercase font-bold text-gray-400">Tanggal Mulai</span>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $rental->tanggalMulai->format('d F Y') }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <span class="text-[10px] uppercase font-bold text-gray-400">Tanggal Selesai</span>
                <p class="text-sm font-semibold text-gray-900 mt-1">{{ $rental->tanggalSelesai->format('d F Y') }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <span class="text-[10px] uppercase font-bold text-gray-400">Total Biaya Sewa</span>
                <p class="text-sm font-extrabold text-blue-600 mt-1">Rp {{ number_format($rental->totalBiaya, 0, ',', '.') }}</p>
            </div>
        </div>

        @if($rental->alasanPenolakan)
            <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-xs">
                <strong>Alasan Penolakan dari Admin:</strong> {{ $rental->alasanPenolakan }}
            </div>
        @endif

        <!-- List of Equipment in this Rental -->
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Daftar Alat Disewa</h3>
            <div class="overflow-x-auto border border-gray-100 rounded-xl">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-500 text-[10px] uppercase">
                        <tr>
                            <th class="py-2.5 px-3">Nama Alat</th>
                            <th class="py-2.5 px-3">Jumlah</th>
                            <th class="py-2.5 px-3">Harga Satuan</th>
                            <th class="py-2.5 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($rental->rentalDetails as $detail)
                            <tr>
                                <td class="py-3 px-3 font-medium text-gray-900">
                                    {{ $detail->equipment->nama ?? 'Unit Alat' }}
                                </td>
                                <td class="py-3 px-3 text-gray-600">
                                    {{ $detail->jumlah }} unit
                                </td>
                                <td class="py-3 px-3 text-gray-600">
                                    Rp {{ number_format($detail->hargaSewaSatuan, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-3 text-right font-semibold text-gray-900">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($rental->returnRecord)
            <!-- Return Record & Fines -->
            <div class="p-4 bg-gray-50 rounded-xl space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-700">Status Pengembalian Alat</h3>
                    <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $rental->returnRecord->kondisiAlat === 'Baik' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                        Kondisi: {{ $rental->returnRecord->kondisiAlat }}
                    </span>
                </div>
                <div class="grid {{ $rental->statusPenyewaan !== 'Selesai' ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 text-xs text-gray-600">
                    <div>Tanggal Kembali: <strong class="text-gray-900">{{ $rental->returnRecord->tanggalKembaliAktual->format('d M Y') }}</strong></div>
                    @if($rental->statusPenyewaan !== 'Selesai')
                        <div>
                            Keterlambatan:
                            @if($rental->returnRecord->terlambat)
                                <strong class="text-red-600">{{ $rental->returnRecord->selisihHariTerlambat }} hari terlambat</strong>
                            @else
                                <strong class="text-emerald-600">Tepat Waktu</strong>
                            @endif
                        </div>
                    @endif
                </div>

                @if($rental->statusPenyewaan !== 'Selesai' && $rental->returnRecord->fines->count() > 0)
                    <div class="pt-2 border-t border-gray-200 space-y-1.5">
                        <span class="text-[11px] font-bold text-red-700 uppercase">Rincian Denda:</span>
                        @foreach($rental->returnRecord->fines as $fine)
                            <div class="flex justify-between text-xs text-red-800 bg-red-50 p-2 rounded-lg">
                                <span>{{ $fine->jenisDenda }} ({{ $fine->alasan }})</span>
                                <span class="font-bold">+Rp {{ number_format($fine->jumlahDenda, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- Payments Section -->
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Status Pembayaran</h3>
            @forelse($rental->payments as $payment)
                <div class="p-4 bg-gray-50 rounded-xl flex items-center justify-between text-xs">
                    <div>
                        <div class="font-semibold text-gray-900">Metode: {{ $payment->metode }}</div>
                        <div class="text-[11px] text-gray-500">Tanggal: {{ $payment->tanggalPembayaran->format('d M Y') }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-900">Rp {{ number_format($payment->jumlahDibayar, 0, ',', '.') }}</div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $payment->statusPembayaran === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $payment->statusPembayaran }} {{ $payment->terverifikasi ? '(Terverifikasi)' : '(Belum Diverifikasi)' }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-gray-400">Belum ada catatan pembayaran.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection


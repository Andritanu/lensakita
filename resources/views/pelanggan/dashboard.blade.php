@extends('layouts.app')

@section('title', 'Portal Pelanggan - LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Welcome Profile Card (Meraki UI Card) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <span class="px-2.5 py-0.5 text-xs font-semibold bg-emerald-100 text-emerald-800 rounded-lg">Pelanggan Aktif</span>
                    <span class="text-xs text-gray-400">Portal Mandiri Penyewa</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">
                    {{ $customer->nama ?? $user->namaPengguna }}
                </h1>
                <div class="flex flex-wrap items-center gap-3 mt-1.5 text-xs text-gray-500">
                    <span>Kode Akses: <strong class="font-mono text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">{{ $user->namaPengguna }}</strong></span>
                    <span>&bull;</span>
                    <span>NIK: <span class="font-mono">{{ $customer->nik ?? '-' }}</span></span>
                </div>
            </div>
        </div>

        <div class="flex items-center">
            <div class="px-3 py-2 bg-emerald-50/70 border border-emerald-100 rounded-xl text-emerald-800 text-xs flex items-center">
                <svg class="w-4 h-4 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Akses Data Terisolasi (Hanya Data Pribadi)</span>
            </div>
        </div>
    </div>

    <!-- Riwayat Penyewaan Saya (Meraki UI Table) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
            <div>
                <h2 class="text-sm font-bold text-gray-900">Riwayat & Status Penyewaan Saya</h2>
                <p class="text-[11px] text-gray-500">Daftar seluruh transaksi peminjaman alat yang diajukan oleh Anda</p>
            </div>
            <span class="text-xs text-gray-500">{{ $rentals->count() }} transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                        <th class="py-2.5 px-3">Kode Sewa</th>
                        <th class="py-2.5 px-3">Periode Sewa</th>
                        <th class="py-2.5 px-3">Alat yang Disewa</th>
                        <th class="py-2.5 px-3">Total Biaya</th>
                        <th class="py-2.5 px-3">Status Pengajuan</th>
                        <th class="py-2.5 px-3">Status Sewa</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3 font-mono font-medium text-gray-700">
                                #LK-{{ str_pad($rental->idRental, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-3 px-3 text-gray-600 text-[11px]">
                                {{ $rental->tanggalMulai->format('d M Y') }} &rarr; {{ $rental->tanggalSelesai->format('d M Y') }}
                            </td>
                            <td class="py-3 px-3 text-gray-800">
                                @foreach($rental->rentalDetails as $detail)
                                    <div class="font-medium">{{ $detail->equipment->nama ?? 'Alat' }} (x{{ $detail->jumlah }})</div>
                                @endforeach
                            </td>
                            <td class="py-3 px-3 font-semibold text-gray-900">
                                Rp {{ number_format($rental->totalBiaya, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                @php
                                    $keputusanStyles = [
                                        'Menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $keputusanStyles[$rental->keputusanPengajuan] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $rental->keputusanPengajuan }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                @php
                                    $statusStyles = [
                                        'Dipesan' => 'bg-blue-50 text-blue-700',
                                        'Disewa' => 'bg-purple-50 text-purple-700',
                                        'Dikembalikan' => 'bg-amber-50 text-amber-700',
                                        'Selesai' => 'bg-emerald-50 text-emerald-700',
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $statusStyles[$rental->statusPenyewaan] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $rental->statusPenyewaan }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('pelanggan.rentals.show', $rental->idRental) }}" class="inline-flex items-center px-2.5 py-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 text-xs">
                                <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                Anda belum memiliki riwayat penyewaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $rentals->links() }}
        </div>
    </div>

</div>
@endsection


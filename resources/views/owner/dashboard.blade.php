@extends('layouts.app')

@section('title', 'Dashboard Pengawasan Owner (Read-Only) - LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Top Greeting Banner & Read-Only Notice (Meraki UI Alert Banner) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-1 text-xs font-semibold bg-amber-100 text-amber-800 rounded-lg">Owner Portal</span>
                <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-700 rounded-lg border border-gray-200">
                    Strictly Read-Only
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Dashboard Pengawasan & Pelacakan Bisnis</h1>
            <p class="text-xs sm:text-sm text-gray-500">
                Akses khusus pengawasan operasional, ringkasan performa finansial, dan visibilitas penuh NIK pelanggan untuk pelacakan.
            </p>
        </div>
        <div class="flex items-center">
            <div class="px-3.5 py-2 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-xs flex items-center">
                <svg class="w-4 h-4 mr-2 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Manipulasi data dinonaktifkan</span>
            </div>
        </div>
    </div>

    <!-- Stat Cards Grid (Meraki UI Stat Cards) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pelanggan</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_pelanggan'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Alat</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_alat'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_penyewaan'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-emerald-700 uppercase tracking-wider">Total Pendapatan</p>
            <p class="text-xl font-bold text-emerald-600 mt-2">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-xs bg-blue-50/20">
            <p class="text-xs font-medium text-blue-700 uppercase tracking-wider">Sedang Disewa</p>
            <p class="text-2xl font-bold text-blue-900 mt-2">{{ $stats['sewa_berlangsung'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Sewa Selesai</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['sewa_selesai'] }}</p>
        </div>
    </div>

    <!-- Visibilitas Identitas Lengkap Pelanggan & NIK untuk Pelacakan -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 mb-4 border-b border-gray-100 gap-2">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Visibilitas Identitas Pelanggan (Keperluan Pelacakan & Audit)</h3>
                <p class="text-[11px] text-gray-500">Akses khusus Owner untuk memeriksa profil lengkap dan NIK/KTP pengguna.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-amber-50 text-amber-700 rounded-lg border border-amber-200">
                Audit Trail Ready
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                        <th class="py-2.5 px-3">ID Customer</th>
                        <th class="py-2.5 px-3">Nama Lengkap</th>
                        <th class="py-2.5 px-3">NIK (Nomor KTP)</th>
                        <th class="py-2.5 px-3">Kode Akses</th>
                        <th class="py-2.5 px-3">Riwayat Transaksi</th>
                        <th class="py-2.5 px-3">Tanggal Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3 font-mono font-medium text-gray-500">
                                #CUST-{{ str_pad($customer->idCustomer, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-gray-900">
                                {{ $customer->nama }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="font-mono text-gray-800 font-semibold px-2 py-0.5 bg-gray-100 rounded text-[11px]">
                                    {{ $customer->nik }}
                                </span>
                            </td>
                            <td class="py-3 px-3 font-mono text-blue-700 font-medium">
                                {{ $customer->user->namaPengguna ?? '-' }}
                            </td>
                            <td class="py-3 px-3 text-gray-600">
                                {{ $customer->rentals->count() }} kali penyewaan
                            </td>
                            <td class="py-3 px-3 text-gray-400 text-[11px]">
                                {{ $customer->created_at ? $customer->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400 text-xs">
                                Belum ada data pelanggan untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $customers->links() }}
        </div>
    </div>

    <!-- Aktivitas Penyewaan Terakhir (Read-Only) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Aktivitas Transaksi Penyewaan Terbaru</h3>
                <p class="text-[11px] text-gray-500">Log operasional sewa kamera & peralatan fotografi</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                        <th class="py-2.5 px-3">ID Rental</th>
                        <th class="py-2.5 px-3">Pelanggan</th>
                        <th class="py-2.5 px-3">Periode Sewa</th>
                        <th class="py-2.5 px-3">Total Biaya</th>
                        <th class="py-2.5 px-3">Status Sewa</th>
                        <th class="py-2.5 px-3">Persetujuan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentRentals as $rental)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3 font-mono font-medium text-gray-600">
                                #RENT-{{ $rental->idRental }}
                            </td>
                            <td class="py-3 px-3 font-medium text-gray-900">
                                {{ $rental->customer->nama ?? '-' }}
                            </td>
                            <td class="py-3 px-3 text-gray-600 text-[11px]">
                                {{ $rental->tanggalMulai->format('d/m/Y') }} &rarr; {{ $rental->tanggalSelesai->format('d/m/Y') }}
                            </td>
                            <td class="py-3 px-3 font-semibold text-gray-900">
                                Rp {{ number_format($rental->totalBiaya, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700">
                                    {{ $rental->statusPenyewaan }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-700">
                                    {{ $rental->keputusanPengajuan }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400 text-xs">
                                Belum ada transaksi penyewaan tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection


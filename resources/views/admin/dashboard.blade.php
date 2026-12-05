@extends('layouts.app')

@section('title', 'Dashboard Operasional Admin - LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Top Greeting Banner -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="px-2.5 py-1 text-xs font-semibold bg-purple-100 text-purple-700 rounded-lg">Admin Portal</span>
                <span class="text-xs text-gray-500">Operasional Penuh &bull; CRUD Master & Transaksi</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Dashboard Pengelolaan LensaKita</h1>
            <p class="text-xs sm:text-sm text-gray-500">Pantau transaksi sewa, verifikasi pembayaran, serah terima alat, dan daftar akun pelanggan.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.rentals.index') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-white bg-purple-600 rounded-xl hover:bg-purple-700 shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Kelola Persetujuan Sewa
            </a>
        </div>
    </div>

    <!-- Generated Code Flash Card -->
    @if(session('generated_code'))
        <div class="p-6 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl text-white shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="px-2.5 py-1 text-xs font-bold uppercase tracking-wider bg-white/20 rounded-md">Kode Akses Baru Berhasil Diterbitkan</span>
                    <h2 class="text-2xl font-extrabold mt-2 font-mono tracking-widest">{{ session('generated_code') }}</h2>
                    <p class="text-xs text-blue-100 mt-1">Untuk pelanggan: <strong>{{ session('generated_customer') }}</strong>. Berikan kode akses ini kepada pelanggan untuk digunakan login.</p>
                </div>
                <button onclick="navigator.clipboard.writeText('{{ session('generated_code') }}'); alert('Kode akses disalin ke clipboard!');" class="px-3 py-1.5 bg-white text-blue-600 text-xs font-bold rounded-lg hover:bg-blue-50 transition">
                    Salin Kode
                </button>
            </div>
        </div>
    @endif

    <!-- Meraki UI Stat Cards Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pelanggan</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_pelanggan'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Alat</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_alat'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs">
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Penyewaan</p>
            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $stats['total_sewa'] }}</p>
        </div>
        <a href="{{ route('admin.rentals.index', ['keputusan' => 'Menunggu']) }}" class="bg-white p-5 rounded-2xl border border-amber-200 shadow-xs bg-amber-50/30 hover:bg-amber-50/60 transition group">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-amber-700 uppercase tracking-wider">Menunggu Persetujuan</p>
                <span class="text-[10px] font-bold text-amber-600 bg-amber-100 px-1.5 py-0.5 rounded group-hover:bg-amber-200">Lihat &rarr;</span>
            </div>
            <p class="text-2xl font-bold text-amber-900 mt-2">{{ $stats['sewa_menunggu'] }}</p>
        </a>
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-xs bg-emerald-50/30">
            <p class="text-xs font-medium text-emerald-700 uppercase tracking-wider">Sedang Disewa</p>
            <p class="text-2xl font-bold text-emerald-900 mt-2">{{ $stats['sewa_aktif'] }}</p>
        </div>
    </div>

    <!-- Section: Customer Table (Registered Directly via Frontend) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Daftar Akun Pelanggan Terdaftar</h3>
                <p class="text-[11px] text-gray-500">Pelanggan yang mendaftar secara mandiri melalui halaman registrasi web</p>
            </div>
            <span class="text-xs font-medium text-gray-500">{{ $customers->total() }} Pelanggan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                        <th class="py-2.5 px-3">Pelanggan</th>
                        <th class="py-2.5 px-3">Kode Akses</th>
                        <th class="py-2.5 px-3">NIK</th>
                        <th class="py-2.5 px-3">Total Sewa</th>
                        <th class="py-2.5 px-3">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3">
                                <div class="font-semibold text-gray-900">{{ $customer->nama }}</div>
                                <div class="text-[10px] text-gray-400">ID Customer: #{{ $customer->idCustomer }}</div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-1 font-mono font-bold bg-blue-50 text-blue-700 rounded-md text-[11px]">
                                    {{ $customer->user->namaPengguna ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-gray-600 font-mono text-[11px]">
                                {{ $customer->nik }}
                            </td>
                            <td class="py-3 px-3 text-gray-600">
                                {{ $customer->rentals->count() }} transaksi
                            </td>
                            <td class="py-3 px-3 text-gray-400 text-[11px]">
                                {{ $customer->created_at ? $customer->created_at->format('d M Y') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400 text-xs">
                                Belum ada akun pelanggan terdaftar.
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

</div>
@endsection


@extends('layouts.app')

@section('title', 'Kelola Peralatan Fotografi - Admin LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Page Header (Meraki UI Header Card) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-purple-600 hover:text-purple-800 font-medium">Dashboard Admin</a>
                <span class="text-gray-300">&bull;</span>
                <span class="text-xs text-gray-500">Inventaris Operasional</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Kelola Peralatan Fotografi</h1>
            <p class="text-xs sm:text-sm text-gray-500">Manajemen kamera, lensa, aksesoris, harga sewa per hari, dan ketersediaan stok fisik.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                Kelola Kategori
            </a>
            <a href="{{ route('admin.equipments.create') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-xs transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                + Tambah Alat Baru
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar (Meraki UI Filter Bar) -->
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-xs">
        <form action="{{ route('admin.equipments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari nama kamera, lensa, atau deskripsi..."
                       class="w-full pl-10 pr-4 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>

            <div class="sm:col-span-4">
                <select name="category_id" class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->idCategory }}" {{ request('category_id') == $category->idCategory ? 'selected' : '' }}>
                            {{ $category->namaKategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3 flex items-center space-x-2">
                <button type="submit" class="w-full py-2 px-3 bg-gray-900 hover:bg-black text-white text-xs font-semibold rounded-xl transition">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'category_id']))
                    <a href="{{ route('admin.equipments.index') }}" class="py-2 px-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs rounded-xl transition text-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table (Meraki UI Minimalist Data Table) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Daftar Peralatan Inventaris</h3>
                <p class="text-[11px] text-gray-500">Menampilkan {{ $equipments->total() }} unit perlengkapan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                        <th class="py-2.5 px-3">Peralatan</th>
                        <th class="py-2.5 px-3">Kategori</th>
                        <th class="py-2.5 px-3">Harga Sewa / Hari</th>
                        <th class="py-2.5 px-3">Stok Fisik</th>
                        <th class="py-2.5 px-3">Status Katalog</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($equipments as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3">
                                <div class="flex items-center space-x-3">
                                    @if($item->imageUrl)
                                        <img src="{{ $item->imageUrl }}" alt="{{ $item->nama }}" class="w-10 h-10 rounded-lg object-cover border border-gray-100 shadow-2xs shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-gray-900 text-sm">{{ $item->nama }}</div>
                                        <div class="text-[11px] text-gray-500 line-clamp-1 max-w-xs">{{ $item->deskripsi ?? 'Tanpa deskripsi' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-purple-50 text-purple-700">
                                    {{ $item->category->namaKategori ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-gray-900">
                                Rp {{ number_format($item->hargaSewa, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                @if($item->stok > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                        {{ $item->stok }} unit
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-700">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3">
                                @if($item->tampilDiKatalog)
                                    <span class="inline-flex items-center text-[11px] font-medium text-emerald-700">
                                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500"></span>
                                        Tampil di Katalog
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[11px] font-medium text-gray-400">
                                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-gray-300"></span>
                                        Disembunyikan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center space-x-2">
                                    <a href="{{ route('admin.equipments.edit', $item->idEquipment) }}" class="px-2.5 py-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.equipments.destroy', $item->idEquipment) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus alat {{ $item->nama }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-[11px] font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 text-xs">
                                Tidak ada peralatan yang cocok dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $equipments->links() }}
        </div>
    </div>

</div>
@endsection


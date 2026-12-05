@extends('layouts.app')

@section('title', 'Katalog Kamera & Peralatan Fotografi - LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- Filter & Pengecekan Ketersediaan Tanggal (Meraki UI Filter Component) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div class="flex items-center space-x-2">
                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-900">Filter & Pengecekan Ketersediaan Alat</h2>
            </div>
            @if(request()->hasAny(['q', 'category_id', 'tanggal_mulai', 'tanggal_selesai', 'hanya_tersedia']))
                <a href="{{ route('katalog.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                    Reset Filter
                </a>
            @endif
        </div>

        <form action="{{ route('katalog.index') }}" method="GET" class="space-y-4">
            <!-- Row 1: Search Keyword & Category Filter -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-7 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari kamera, lensa, gimbal, lighting..."
                           class="w-full pl-10 pr-4 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                <div class="md:col-span-5">
                    <select name="category_id" class="w-full px-3 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->idCategory }}" {{ request('category_id') == $category->idCategory ? 'selected' : '' }}>
                                {{ $category->namaKategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Row 2: Pengecekan Ketersediaan Berdasarkan Tanggal Sewa -->
            <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100 space-y-3">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs font-bold text-gray-800">Cek Ketersediaan Jadwal Sewa (Pencegahan Double Booking)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-4">
                        <label for="tanggal_mulai" class="block text-[11px] font-semibold text-gray-600 mb-1">Tanggal Mulai Sewa</label>
                        <input type="date"
                               name="tanggal_mulai"
                               id="tanggal_mulai"
                               value="{{ request('tanggal_mulai', $startDate) }}"
                               class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="tanggal_selesai" class="block text-[11px] font-semibold text-gray-600 mb-1">Tanggal Selesai Sewa</label>
                        <input type="date"
                               name="tanggal_selesai"
                               id="tanggal_selesai"
                               value="{{ request('tanggal_selesai', $endDate) }}"
                               class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="sm:col-span-4 flex items-center space-x-2">
                        <button type="submit" class="w-full py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                            Cek Ketersediaan
                        </button>
                    </div>
                </div>

                <!-- Date check warning if error -->
                @if($dateError)
                    <div class="p-2.5 bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg flex items-center">
                        <svg class="w-4 h-4 mr-1.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $dateError }}
                    </div>
                @endif

                @if($dateCheckActive)
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-xs pt-1 border-t border-blue-100 text-blue-900 gap-2">
                        <div class="flex items-center space-x-1.5 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Menampilkan status ketersediaan untuk: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></span>
                        </div>
                        <label class="inline-flex items-center cursor-pointer text-gray-700">
                            <input type="checkbox"
                                   name="hanya_tersedia"
                                   value="1"
                                   onchange="this.form.submit()"
                                   {{ request('hanya_tersedia') ? 'checked' : '' }}
                                   class="w-3.5 h-3.5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                            <span class="ml-1.5 text-[11px] font-semibold">Hanya alat yang tersedia</span>
                        </label>
                    </div>
                @endif
            </div>
        </form>
    </div>

    <!-- Active Category Pill Badges (Meraki UI Horizontal Pills) -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-2">
        <a href="{{ route('katalog.index', request()->except('category_id')) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition shrink-0 {{ !request('category_id') ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
            Semua ({{ $equipments->count() }})
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('katalog.index', array_merge(request()->all(), ['category_id' => $cat->idCategory])) }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition shrink-0 {{ request('category_id') == $cat->idCategory ? 'bg-blue-600 text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
                {{ $cat->namaKategori }}
            </a>
        @endforeach
    </div>

    <!-- Equipment Cards Grid (Meraki UI Grid Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($equipments as $item)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-md transition duration-200 flex flex-col justify-between overflow-hidden group">
                <!-- Top Card Image with Badge -->
                <div class="relative bg-gradient-to-br from-gray-50 to-gray-100 h-52 flex items-center justify-center border-b border-gray-100 overflow-hidden">
                    @if($item->imageUrl)
                        <img src="{{ $item->imageUrl }}"
                             alt="{{ $item->nama }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-white shadow-xs flex items-center justify-center text-blue-600 group-hover:scale-105 transition-transform duration-300">
                            @if(stripos($item->nama, 'lensa') !== false || stripos($item->category->namaKategori ?? '', 'lensa') !== false)
                                <!-- Lens Icon -->
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" stroke-width="2" />
                                    <circle cx="12" cy="12" r="5" stroke-width="2" />
                                    <circle cx="12" cy="12" r="2" stroke-width="2" />
                                </svg>
                            @elseif(stripos($item->nama, 'light') !== false || stripos($item->category->namaKategori ?? '', 'light') !== false)
                                <!-- Flash / Light Icon -->
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            @else
                                <!-- Camera Icon -->
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            @endif
                        </div>
                    @endif

                    <!-- Category Badge -->
                    <span class="absolute top-4 left-4 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-white/90 backdrop-blur-xs text-gray-700 rounded-lg shadow-2xs border border-gray-100">
                        {{ $item->category->namaKategori ?? 'Fotografi' }}
                    </span>

                    <!-- Stock Status Tag -->
                    <div class="absolute top-4 right-4">
                        @if($dateCheckActive)
                            @if($item->is_available_for_dates)
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-emerald-500 text-white rounded-lg shadow-2xs flex items-center">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white mr-1.5 animate-ping"></span>
                                    Sisa {{ $item->dynamic_available_stock }} Unit
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-red-600 text-white rounded-lg shadow-2xs">
                                    Penuh / Tersewa
                                </span>
                            @endif
                        @else
                            @if($item->stok > 0)
                                <span class="px-2.5 py-1 text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg">
                                    Stok: {{ $item->stok }} Unit
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-semibold bg-red-50 text-red-700 border border-red-200 rounded-lg">
                                    Stok Habis
                                </span>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6 flex flex-col justify-between flex-grow space-y-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition">
                            {{ $item->nama }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-2 line-clamp-2 leading-relaxed">
                            {{ $item->deskripsi ?: 'Unit kamera / peralatan fotografi terawat siap pakai untuk keperluan sewa profesional.' }}
                        </p>
                    </div>

                    <!-- Price & Date Availability Status -->
                    <div class="pt-4 border-t border-gray-100">
                        <div class="flex items-baseline justify-between mb-3">
                            <span class="text-[11px] font-medium text-gray-400 uppercase">Tarif Sewa</span>
                            <div class="text-right">
                                <span class="text-lg font-extrabold text-blue-600">
                                    Rp {{ number_format($item->hargaSewa, 0, ',', '.') }}
                                </span>
                                <span class="text-[11px] text-gray-400">/ hari</span>
                            </div>
                        </div>

                        <!-- Date Check details if active -->
                        @if($dateCheckActive)
                            <div class="mb-3 p-2.5 rounded-xl text-[11px] {{ $item->is_available_for_dates ? 'bg-emerald-50 text-emerald-800 border border-emerald-100' : 'bg-red-50 text-red-800 border border-red-100' }}">
                                @if($item->is_available_for_dates)
                                    <div class="font-semibold flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Tersedia {{ $item->dynamic_available_stock }} dari {{ $item->stok }} unit fisik
                                    </div>
                                    <div class="text-[10px] text-emerald-600 mt-0.5">
                                        ({{ $item->dynamic_booked_stock }} unit telah dipesan/disewa pada tanggal ini)
                                    </div>
                                @else
                                    <div class="font-semibold flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Seluruh {{ $item->stok }} unit telah terisi pada jadwal ini
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- Action Button -->
                        @if($dateCheckActive && ! $item->is_available_for_dates)
                            <button type="button" disabled class="w-full py-2.5 px-4 bg-gray-100 text-gray-400 text-xs font-semibold rounded-xl cursor-not-allowed text-center">
                                Jadwal Penuh
                            </button>
                        @else
                            @auth
                                @if(Auth::user()->role === 'Pelanggan')
                                    <a href="{{ route('pelanggan.rentals.create', ['equipment_id' => $item->idEquipment, 'tanggal_mulai' => request('tanggal_mulai', $startDate), 'tanggal_selesai' => request('tanggal_selesai', $endDate)]) }}" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-xs transition text-center flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        <span>Ajukan Sewa Alat Ini</span>
                                    </a>
                                @else
                                    <span class="w-full inline-block py-2 px-3 bg-gray-50 border border-gray-100 text-gray-600 text-xs font-medium rounded-xl text-center">
                                        Mode Tinjauan ({{ Auth::user()->role }})
                                    </span>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl shadow-xs transition text-center block">
                                    Masuk untuk Menyewa
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-12 rounded-3xl border border-gray-100 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                </svg>
                <h3 class="text-base font-bold text-gray-800">Tidak Ada Peralatan yang Ditemukan</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                    Coba sesuaikan kata kunci pencarian, ubah pilihan kategori, atau ganti rentang tanggal sewa.
                </p>
                <div class="mt-4">
                    <a href="{{ route('katalog.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 text-xs font-semibold rounded-xl hover:bg-blue-100 transition">
                        Tampilkan Semua Alat
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection


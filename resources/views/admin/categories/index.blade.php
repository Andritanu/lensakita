@extends('layouts.app')

@section('title', 'Kelola Kategori Peralatan - Admin LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Page Header -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-purple-600 hover:text-purple-800 font-medium">Dashboard Admin</a>
                <span class="text-gray-300">&bull;</span>
                <span class="text-xs text-gray-500">Master Data</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Kelola Kategori Peralatan</h1>
            <p class="text-xs sm:text-sm text-gray-500">Klasifikasikan perlengkapan fotografi (misal: Kamera DSLR, Mirrorless, Lensa, Lighting, Audio).</p>
        </div>
        <div>
            <a href="{{ route('admin.equipments.index') }}" class="inline-flex items-center px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                </svg>
                Ke Inventaris Alat
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Form Tambah Kategori (Meraki UI Form Card) -->
        <div class="lg:col-span-1 bg-white p-6 rounded-2xl border border-gray-100 shadow-xs self-start">
            <div class="flex items-center space-x-2 pb-4 mb-4 border-b border-gray-100">
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Tambah Kategori Baru</h3>
                    <p class="text-[11px] text-gray-500">Definisikan klasifikasi baru</p>
                </div>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="namaKategori" class="block text-xs font-semibold text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text"
                           name="namaKategori"
                           id="namaKategori"
                           value="{{ old('namaKategori') }}"
                           required
                           placeholder="Contoh: Lighting & Strobe"
                           class="w-full px-3 py-2 text-xs bg-gray-50 border @error('namaKategori') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    @error('namaKategori')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-2.5 px-4 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Kategori (Meraki UI Data Table) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Daftar Kategori Terdaftar</h3>
                    <p class="text-[11px] text-gray-500">Total: {{ $categories->total() }} kategori</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                            <th class="py-2.5 px-3">ID</th>
                            <th class="py-2.5 px-3">Nama Kategori</th>
                            <th class="py-2.5 px-3">Jumlah Alat</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($categories as $category)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3 px-3 font-mono text-gray-400">
                                    #CAT-{{ $category->idCategory }}
                                </td>
                                <td class="py-3 px-3 font-semibold text-gray-900">
                                    <span id="name-display-{{ $category->idCategory }}">{{ $category->namaKategori }}</span>
                                    <!-- Inline Edit Form (Hidden by default) -->
                                    <form id="edit-form-{{ $category->idCategory }}" action="{{ route('admin.categories.update', $category->idCategory) }}" method="POST" class="hidden mt-1">
                                        @csrf
                                        @method('PUT')
                                        <div class="flex items-center space-x-2">
                                            <input type="text" name="namaKategori" value="{{ $category->namaKategori }}" required class="px-2 py-1 text-xs border border-purple-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-purple-500">
                                            <button type="submit" class="px-2 py-1 bg-purple-600 text-white text-[11px] font-semibold rounded-lg hover:bg-purple-700">Simpan</button>
                                            <button type="button" onclick="cancelEdit({{ $category->idCategory }})" class="px-2 py-1 bg-gray-200 text-gray-700 text-[11px] rounded-lg">Batal</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="py-3 px-3 text-gray-600">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-700">
                                        {{ $category->equipments_count }} unit alat
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right">
                                    <div class="inline-flex items-center space-x-2">
                                        <button type="button" onclick="toggleEdit({{ $category->idCategory }})" class="px-2.5 py-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.categories.destroy', $category->idCategory) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $category->namaKategori }}?');" class="inline">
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
                                <td colspan="4" class="py-8 text-center text-gray-400 text-xs">
                                    Belum ada kategori yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    function toggleEdit(id) {
        document.getElementById('name-display-' + id).classList.add('hidden');
        document.getElementById('edit-form-' + id).classList.remove('hidden');
    }

    function cancelEdit(id) {
        document.getElementById('name-display-' + id).classList.remove('hidden');
        document.getElementById('edit-form-' + id).classList.add('hidden');
    }
</script>
@endpush
@endsection


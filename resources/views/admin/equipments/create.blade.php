@extends('layouts.app')

@section('title', 'Tambah Peralatan Baru - Admin LensaKita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.equipments.index') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Inventaris Alat
        </a>
    </div>

    <!-- Form Card (Meraki UI Form) -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs">
        <div class="pb-4 mb-6 border-b border-gray-100">
            <h1 class="text-lg font-bold text-gray-900">Tambah Peralatan Fotografi Baru</h1>
            <p class="text-xs text-gray-500 mt-1">Lengkapi informasi spesifikasi, tarif sewa harian, dan kuota unit stok.</p>
        </div>

        <form action="{{ route('admin.equipments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Kategori -->
            <div>
                <label for="category_id" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                    Kategori Alat <span class="text-red-500">*</span>
                </label>
                <select name="category_id" id="category_id" required class="w-full px-3 py-2 text-xs bg-gray-50 border @error('category_id') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->idCategory }}" {{ old('category_id') == $cat->idCategory ? 'selected' : '' }}>
                            {{ $cat->namaKategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Alat -->
            <div>
                <label for="nama" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                    Nama Peralatan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       value="{{ old('nama') }}"
                       required
                       placeholder="Contoh: Canon EOS R6 Mark II Mirrorless"
                       class="w-full px-3 py-2 text-xs bg-gray-50 border @error('nama') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                @error('nama')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Foto / Gambar Peralatan -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                    Foto / Gambar Produk
                </label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-2xl hover:border-blue-400 transition bg-gray-50/50" id="dropzone">
                    <div class="space-y-2 text-center" id="uploadPlaceholder">
                        <div class="mx-auto h-12 w-12 text-gray-400 flex items-center justify-center rounded-xl bg-white shadow-2xs">
                            <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="flex text-xs text-gray-600 justify-center">
                            <label for="gambar" class="relative cursor-pointer bg-transparent rounded-md font-bold text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                <span>Pilih file gambar</span>
                                <input id="gambar" name="gambar" type="file" accept="image/*" class="sr-only" onchange="previewImage(this)">
                            </label>
                            <p class="pl-1">atau seret ke sini</p>
                        </div>
                        <p class="text-[10px] text-gray-400">Format: JPG, JPEG, PNG, WEBP (Maksimal 5MB)</p>
                    </div>

                    <!-- Image Preview Container -->
                    <div id="imagePreviewContainer" class="hidden text-center space-y-3">
                        <img id="imagePreview" src="#" alt="Preview" class="mx-auto max-h-48 rounded-xl object-contain border border-gray-200 shadow-xs">
                        <button type="button" onclick="removeImage()" class="px-2.5 py-1 text-[11px] font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 rounded-lg transition inline-flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Ganti / Hapus Gambar
                        </button>
                    </div>
                </div>

                <!-- Opsi URL Gambar -->
                <div class="mt-2">
                    <input type="url"
                           name="gambar_url"
                           id="gambar_url"
                           value="{{ old('gambar_url') }}"
                           placeholder="Atau tempel URL gambar web (misal: https://images.unsplash.com/...)"
                           class="w-full px-3 py-2 text-xs bg-gray-50 border @error('gambar_url') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <p class="text-[10px] text-gray-400 mt-1">Anda dapat mengunggah file dari komputer/HP atau menempelkan tautan gambar online.</p>
                </div>

                @error('gambar')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
                @error('gambar_url')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                    Deskripsi / Kelengkapan
                </label>
                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="3"
                          placeholder="Jelaskan spesifikasi ringkas, paket kelengkapan (baterai, charger, strap, memori), dan catatan penting..."
                          class="w-full px-3 py-2 text-xs bg-gray-50 border @error('deskripsi') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Harga Sewa -->
                <div>
                    <label for="hargaSewa" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                        Harga Sewa per Hari (Rp) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 text-xs font-semibold">
                            Rp
                        </div>
                        <input type="number"
                               name="hargaSewa"
                               id="hargaSewa"
                               value="{{ old('hargaSewa', 150000) }}"
                               step="any"
                               min="0"
                               required
                               placeholder="150000"
                               class="w-full pl-9 pr-3 py-2 text-xs bg-gray-50 border @error('hargaSewa') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                    @error('hargaSewa')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok Fisik -->
                <div>
                    <label for="stok" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                        Jumlah Stok Fisik <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="stok"
                           id="stok"
                           value="{{ old('stok', 1) }}"
                           min="0"
                           required
                           placeholder="Contoh: 3"
                           class="w-full px-3 py-2 text-xs bg-gray-50 border @error('stok') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    @error('stok')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tampil di Katalog Toggle -->
            <div class="pt-2">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox"
                           name="tampilDiKatalog"
                           value="1"
                           {{ old('tampilDiKatalog', '1') ? 'checked' : '' }}
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <div class="ml-2.5">
                        <span class="text-xs font-semibold text-gray-900">Tampilkan di Halaman Katalog Pelanggan</span>
                        <p class="text-[11px] text-gray-400">Jika dicentang, alat ini dapat dicari dan dilihat oleh pelanggan di katalog.</p>
                    </div>
                </label>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.equipments.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-xs transition">
                    Simpan Peralatan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');
        const placeholder = document.getElementById('uploadPlaceholder');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        const input = document.getElementById('gambar');
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');
        const placeholder = document.getElementById('uploadPlaceholder');

        input.value = '';
        preview.src = '#';
        container.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
</script>
@endsection


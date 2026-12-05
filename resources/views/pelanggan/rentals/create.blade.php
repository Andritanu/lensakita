@extends('layouts.app')

@section('title', 'Form Pengajuan Sewa - LensaKita')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('katalog.index') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Katalog
        </a>
        <span class="text-xs text-gray-400">Pengajuan Sewa Mandiri</span>
    </div>

    <!-- Booking Card (Meraki UI Form Card) -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs">
        <div class="pb-4 mb-6 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-gray-900">Form Pengajuan Sewa Peralatan</h1>
                <p class="text-xs text-gray-500 mt-1">Status pengajuan awal akan berstatus <strong>Dipesan</strong> dan ditinjau oleh Admin.</p>
            </div>
            <span class="px-2.5 py-1 text-[11px] font-semibold bg-blue-50 text-blue-700 rounded-lg border border-blue-200">
                Status: Dipesan
            </span>
        </div>

        <form action="{{ route('pelanggan.rentals.store') }}" method="POST" id="bookingForm" class="space-y-5">
            @csrf

            <!-- Equipment Selection -->
            <div>
                <label for="equipment_id" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                    Pilih Peralatan <span class="text-red-500">*</span>
                </label>
                <select name="equipment_id" id="equipment_id" required onchange="updatePrice()" class="w-full px-3 py-2.5 text-xs bg-gray-50 border @error('equipment_id') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    <option value="">-- Pilih Kamera / Perlengkapan Fotografi --</option>
                    @foreach($equipments as $eq)
                        <option value="{{ $eq->idEquipment }}"
                                data-price="{{ (int)$eq->hargaSewa }}"
                                data-stock="{{ $eq->stok }}"
                                data-category="{{ $eq->category->namaKategori ?? '' }}"
                                {{ old('equipment_id', $selectedEquipment?->idEquipment) == $eq->idEquipment ? 'selected' : '' }}>
                            {{ $eq->nama }} &mdash; Rp {{ number_format($eq->hargaSewa, 0, ',', '.') }}/hari (Stok Fisik: {{ $eq->stok }})
                        </option>
                    @endforeach
                </select>
                @error('equipment_id')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date Range (Tanggal Mulai & Selesai) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tanggal_mulai" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                        Tanggal Mulai Sewa <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           name="tanggal_mulai"
                           id="tanggal_mulai"
                           value="{{ old('tanggal_mulai', $prefilledStart ?: date('Y-m-d')) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           onchange="updatePrice()"
                           class="w-full px-3 py-2 text-xs bg-gray-50 border @error('tanggal_mulai') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    @error('tanggal_mulai')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                        Tanggal Selesai Sewa <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           name="tanggal_selesai"
                           id="tanggal_selesai"
                           value="{{ old('tanggal_selesai', $prefilledEnd ?: date('Y-m-d', strtotime('+1 day'))) }}"
                           min="{{ date('Y-m-d') }}"
                           required
                           onchange="updatePrice()"
                           class="w-full px-3 py-2 text-xs bg-gray-50 border @error('tanggal_selesai') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    @error('tanggal_selesai')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Quantity -->
            <div>
                <label for="jumlah" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">
                    Jumlah Unit Disewa <span class="text-red-500">*</span>
                </label>
                <div class="relative w-40">
                    <input type="number"
                           name="jumlah"
                           id="jumlah"
                           value="{{ old('jumlah', 1) }}"
                           min="1"
                           required
                           onchange="updatePrice()"
                           oninput="updatePrice()"
                           class="w-full px-3 py-2 text-xs bg-gray-50 border @error('jumlah') border-red-300 ring-1 ring-red-300 @else border-gray-200 @enderror rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                @error('jumlah')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Summary Card (Meraki UI Calculation Breakdown) -->
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 space-y-2 text-xs">
                <div class="font-bold text-gray-800 text-sm flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Ringkasan Estimasi Biaya
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Durasi Sewa:</span>
                    <span id="durasiText" class="font-semibold text-gray-900">-</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Tarif per Unit:</span>
                    <span id="tarifText" class="font-semibold text-gray-900">-</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Jumlah Unit:</span>
                    <span id="qtyText" class="font-semibold text-gray-900">1 unit</span>
                </div>
                <div class="pt-2 border-t border-gray-200 flex justify-between items-baseline font-bold">
                    <span class="text-gray-800 text-sm">Total Biaya Sewa:</span>
                    <span id="totalText" class="text-base text-blue-600 font-extrabold">-</span>
                </div>
            </div>

            <!-- Double booking validation reminder notice -->
            <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl text-blue-800 text-xs flex items-start">
                <svg class="w-4 h-4 mr-2 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>
                    <strong>Pencegahan Double Booking:</strong> Sistem secara otomatis mengunci dan memverifikasi ketersediaan stok fisik sesaat sebelum data disimpan. Jika jadwal telah terisi penuh oleh pelanggan lain, pengajuan akan dibatalkan otomatis.
                </span>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                <a href="{{ route('katalog.index') }}" class="px-4 py-2 text-xs font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-xs transition">
                    Kirim Pengajuan Sewa (Dipesan)
                </button>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    function updatePrice() {
        const select = document.getElementById('equipment_id');
        const startInput = document.getElementById('tanggal_mulai').value;
        const endInput = document.getElementById('tanggal_selesai').value;
        const qty = parseInt(document.getElementById('jumlah').value) || 1;

        const durasiText = document.getElementById('durasiText');
        const tarifText = document.getElementById('tarifText');
        const qtyText = document.getElementById('qtyText');
        const totalText = document.getElementById('totalText');

        qtyText.innerText = qty + ' unit';

        const selectedOption = select.options[select.selectedIndex];
        if (!selectedOption || !selectedOption.value) {
            durasiText.innerText = '-';
            tarifText.innerText = '-';
            totalText.innerText = '-';
            return;
        }

        const price = parseInt(selectedOption.getAttribute('data-price')) || 0;
        tarifText.innerText = 'Rp ' + price.toLocaleString('id-ID') + ' / hari';

        if (!startInput || !endInput) {
            durasiText.innerText = '-';
            totalText.innerText = '-';
            return;
        }

        const start = new Date(startInput);
        const end = new Date(endInput);

        if (end < start) {
            durasiText.innerText = 'Tanggal tidak valid';
            totalText.innerText = 'Tanggal tidak valid';
            return;
        }

        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // inclusive
        durasiText.innerText = diffDays + ' hari (' + startInput + ' s/d ' + endInput + ')';

        const total = price * qty * diffDays;
        totalText.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', updatePrice);
</script>
@endpush
@endsection


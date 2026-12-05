@extends('layouts.app')

@section('title', 'Detail Operasional Transaksi #LK-' . $rental->idRental . ' - Admin LensaKita')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.rentals.index') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Sewa
        </a>
        <div class="flex items-center space-x-2">
            <span class="text-xs text-gray-500">ID Transaksi:</span>
            <span class="font-mono font-bold text-gray-900 bg-gray-100 px-2 py-0.5 rounded text-xs">#LK-{{ str_pad($rental->idRental, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    <!-- Stepper State Machine (Meraki UI Horizontal Stepper) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">Siklus Status Penyewaan (State Machine)</h2>
            <div class="flex items-center space-x-2">
                <span class="text-xs font-semibold text-gray-500">Persetujuan:</span>
                @if($rental->keputusanPengajuan === 'Disetujui')
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                @elseif($rental->keputusanPengajuan === 'Menunggu')
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu</span>
                @else
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                @endif
            </div>
        </div>

        @php
            $states = ['Dipesan', 'Disewa', 'Dikembalikan', 'Selesai'];
            $currentIndex = array_search($rental->statusPenyewaan, $states);
            if ($currentIndex === false) $currentIndex = 0;
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach($states as $idx => $st)
                <div class="p-3 rounded-xl border flex items-center space-x-3 {{ $idx <= $currentIndex ? 'bg-purple-50/50 border-purple-200 text-purple-900 font-semibold' : 'bg-gray-50 border-gray-100 text-gray-400' }}">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $idx <= $currentIndex ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                        {{ $idx + 1 }}
                    </div>
                    <div>
                        <div class="text-xs">{{ $st }}</div>
                        <div class="text-[10px] font-normal text-gray-400">
                            @if($st === 'Dipesan') Pengajuan / Booking
                            @elseif($st === 'Disewa') Alat Fisik Diserahkan
                            @elseif($st === 'Dikembalikan') Alat Dikembalikan
                            @elseif($st === 'Selesai') Tuntas & Pembayaran Lunas
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Main Grid: Info & Operations -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left Column: Customer & Item Information -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Customer Card -->
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 pb-2 border-b border-gray-100">
                    Data Penyewa
                </h3>
                <div>
                    <div class="font-bold text-gray-900 text-sm">{{ $rental->customer->nama ?? 'Pelanggan' }}</div>
                    <div class="text-xs text-gray-500 font-mono mt-0.5">NIK: {{ $rental->customer->nik ?? '-' }}</div>
                    <div class="text-xs text-purple-600 font-mono mt-0.5">Kode Akses: {{ $rental->customer->user->namaPengguna ?? '-' }}</div>
                </div>
                <div class="pt-2 border-t border-gray-50 text-xs text-gray-500 flex justify-between">
                    <span>Jadwal Sewa:</span>
                    <span class="font-semibold text-gray-900">{{ $rental->tanggalMulai->format('d/m/Y') }} &rarr; {{ $rental->tanggalSelesai->format('d/m/Y') }}</span>
                </div>
                <div class="text-xs text-gray-500 flex justify-between">
                    <span>Durasi Sewa:</span>
                    <span class="font-semibold text-gray-900">{{ max(1, $rental->tanggalMulai->diffInDays($rental->tanggalSelesai) + 1) }} Hari</span>
                </div>
            </div>

            <!-- Equipment Items Card -->
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 pb-2 border-b border-gray-100">
                    Peralatan Disewa
                </h3>
                <div class="space-y-2">
                    @foreach($rental->rentalDetails as $detail)
                        <div class="p-3 bg-gray-50 rounded-xl text-xs space-y-1">
                            <div class="font-bold text-gray-900">{{ $detail->equipment->nama ?? 'Unit Alat' }}</div>
                            <div class="flex justify-between text-gray-500">
                                <span>{{ $detail->jumlah }} unit &times; Rp {{ number_format($detail->hargaSewaSatuan, 0, ',', '.') }}</span>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action: Persetujuan / Serah Terima / Selesai Card -->
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-xs space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 pb-2 border-b border-gray-100">
                    Status Operasional & Serah Terima
                </h3>

                <!-- 1. If Menunggu: Approve / Reject -->
                @if($rental->keputusanPengajuan === 'Menunggu')
                    <div class="space-y-2">
                        <form action="{{ route('admin.rentals.approve', $rental->idRental) }}" method="POST" onsubmit="return confirm('Setujui pengajuan sewa ini?');">
                            @csrf
                            <button type="submit" class="w-full py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                Setujui Pengajuan Sewa
                            </button>
                        </form>
                    </div>
                @endif

                <!-- 2. If Disetujui & Dipesan: Serah Terima Fisik (Dipesan -> Disewa) -->
                @if($rental->keputusanPengajuan === 'Disetujui' && $rental->statusPenyewaan === 'Dipesan')
                    <div class="p-3 bg-purple-50/60 border border-purple-200 rounded-xl text-xs text-purple-900 space-y-2">
                        <div class="font-bold flex items-center">
                            <svg class="w-4 h-4 mr-1 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Pengajuan Telah Disetujui
                        </div>
                        <p class="text-[11px] text-purple-700">
                            Status sewa tetap 'Dipesan' sampai barang diserahkan secara fisik kepada pelanggan.
                        </p>
                        <form action="{{ route('admin.rentals.handover', $rental->idRental) }}" method="POST" onsubmit="return confirm('Serahkan alat fisik kepada pelanggan dan ubah status menjadi Disewa?');">
                            @csrf
                            <button type="submit" class="w-full py-2.5 px-3 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                Serah Terima Fisik (Ubah ke Disewa)
                            </button>
                        </form>
                    </div>
                @elseif($rental->statusPenyewaan === 'Disewa')
                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-900">
                        <div class="font-bold">Barang Sedang Dibawa Pelanggan (Disewa)</div>
                        <p class="text-[11px] text-blue-700 mt-1">Lakukan pencatatan pengembalian pada panel di sebelah kanan saat pelanggan mengembalikan barang.</p>
                    </div>
                @endif

                <!-- 3. Finalize: Selesai -->
                @if($rental->statusPenyewaan === 'Dikembalikan')
                    <div class="pt-3 border-t border-gray-100 space-y-2">
                        <div class="text-xs font-bold text-gray-800">Finalisasi Transaksi:</div>
                        @if($rental->canBeCompleted())
                            <div class="p-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] rounded-xl">
                                Alat sudah dikembalikan dan pembayaran telah lunas & terverifikasi. Transaksi siap ditutup.
                            </div>
                            <form action="{{ route('admin.rentals.complete', $rental->idRental) }}" method="POST" onsubmit="return confirm('Selesaikan transaksi sewa ini?');">
                                @csrf
                                <button type="submit" class="w-full py-2.5 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                    Akhiri Transaksi (Status: Selesai)
                                </button>
                            </form>
                        @else
                            <div class="p-2.5 bg-amber-50 border border-amber-200 text-amber-800 text-[11px] rounded-xl space-y-1">
                                <div class="font-bold">Belum Dapat Diselesaikan:</div>
                                @if(! $rental->isPaymentLunas())
                                    <div>&bull; Pembayaran belum lunas atau belum terverifikasi secara penuh.</div>
                                @endif
                            </div>
                            <button type="button" disabled class="w-full py-2.5 px-3 bg-gray-100 text-gray-400 text-xs font-semibold rounded-xl cursor-not-allowed">
                                Selesaikan Transaksi (Syarat Belum Terpenuhi)
                            </button>
                        @endif
                    </div>
                @elseif($rental->statusPenyewaan === 'Selesai')
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 font-bold flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Transaksi Selesai & Ditutup
                    </div>
                @endif
            </div>

        </div>

        <!-- Right Column: Returns, Fines, and Payments -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Panel 1: Pengembalian Alat (return_records) -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Pengembalian Alat</h3>
                        <p class="text-[11px] text-gray-500">Catat tanggal kembali aktual dan kondisi fisik peralatan</p>
                    </div>
                    @if($rental->returnRecord)
                        <span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Telah Dicatat Kembali
                        </span>
                    @endif
                </div>

                @if($rental->returnRecord)
                    <!-- Display Return Record Details -->
                    <div class="grid grid-cols-1 {{ $rental->statusPenyewaan !== 'Selesai' ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-3 p-4 bg-gray-50 rounded-xl text-xs">
                        <div>
                            <span class="text-[10px] text-gray-400 uppercase font-bold">Tanggal Kembali Aktual</span>
                            <div class="font-semibold text-gray-900 mt-0.5">{{ $rental->returnRecord->tanggalKembaliAktual->format('d F Y') }}</div>
                        </div>
                        <div>
                            <span class="text-[10px] text-gray-400 uppercase font-bold">Kondisi Alat</span>
                            <div class="mt-0.5">
                                @if($rental->returnRecord->kondisiAlat === 'Baik')
                                    <span class="font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded text-[11px]">Baik</span>
                                @else
                                    <span class="font-bold text-red-700 bg-red-100 px-2 py-0.5 rounded text-[11px]">Rusak</span>
                                @endif
                            </div>
                        </div>
                        @if($rental->statusPenyewaan !== 'Selesai')
                            <div>
                                <span class="text-[10px] text-gray-400 uppercase font-bold">Keterlambatan</span>
                                <div class="mt-0.5">
                                    @if($rental->returnRecord->terlambat)
                                        <span class="font-bold text-red-700 bg-red-100 px-2 py-0.5 rounded text-[11px]">
                                            Terlambat {{ $rental->returnRecord->selisihHariTerlambat }} Hari
                                        </span>
                                    @else
                                        <span class="font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded text-[11px]">Tepat Waktu</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if($rental->returnRecord->keteranganKondisi)
                            <div class="{{ $rental->statusPenyewaan !== 'Selesai' ? 'sm:col-span-3' : 'sm:col-span-2' }} pt-2 border-t border-gray-200 text-gray-600">
                                <strong>Keterangan:</strong> {{ $rental->returnRecord->keteranganKondisi }}
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Form Record Return -->
                    @if(in_array($rental->statusPenyewaan, ['Disewa', 'Dipesan']))
                        <form action="{{ route('admin.rentals.return', $rental->idRental) }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Kembali Aktual</label>
                                    <input type="date" name="tanggalKembaliAktual" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <p class="text-[10px] text-gray-400 mt-1">Jadwal selesai sewa: {{ $rental->tanggalSelesai->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kondisi Alat Saat Kembali</label>
                                    <select name="kondisiAlat" required class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="Baik">Baik (Lengkap & Normal)</option>
                                        <option value="Rusak">Rusak (Ada Kerusakan / Cacat)</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Kondisi / Kelengkapan (Opsional)</label>
                                <input type="text" name="keteranganKondisi" placeholder="Contoh: Lensa ada baret halus di filter, body mulus..." class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                            <div class="pt-2">
                                <button type="submit" class="py-2 px-4 bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                    Simpan Pengembalian Alat
                                </button>
                            </div>
                        </form>
                    @else
                        <p class="text-xs text-gray-400">Pengembalian hanya dapat diproses setelah alat diserahterimakan ke pelanggan ('Disewa').</p>
                    @endif
                @endif
            </div>

            {{-- Panel 2: Form Input Denda Manual (Tidak dimunculkan jika status sudah Selesai & Ditutup) --}}
            @if($rental->statusPenyewaan !== 'Selesai' && $rental->returnRecord && ($rental->returnRecord->terlambat || $rental->returnRecord->kondisiAlat === 'Rusak' || $rental->returnRecord->fines->count() > 0))
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Denda Keterlambatan & Kerusakan</h3>
                            <p class="text-[11px] text-gray-500">Nominal dan alasan denda diinput manual oleh Admin</p>
                        </div>
                        <span class="text-xs font-bold text-red-600">
                            Total Denda: Rp {{ number_format($rental->getTotalFines(), 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Fines List -->
                    @if($rental->returnRecord->fines->count() > 0)
                        <div class="space-y-2">
                            @foreach($rental->returnRecord->fines as $fine)
                                <div class="p-3 bg-red-50/50 border border-red-100 rounded-xl text-xs flex items-center justify-between">
                                    <div>
                                        <span class="font-bold text-red-800">{{ $fine->jenisDenda }}</span>
                                        <p class="text-gray-600 text-[11px] mt-0.5">Alasan: {{ $fine->alasan }}</p>
                                    </div>
                                    <span class="font-bold text-red-700 text-sm">
                                        +Rp {{ number_format($fine->jumlahDenda, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Form Add Fine -->
                    <form action="{{ route('admin.rentals.fines.store', $rental->idRental) }}" method="POST" class="p-4 bg-gray-50 rounded-xl space-y-3">
                        @csrf
                        <div class="text-xs font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Input Denda Manual
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Jenis Denda</label>
                                <select name="jenisDenda" required class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                                    <option value="Keterlambatan" {{ $rental->returnRecord->terlambat ? 'selected' : '' }}>Keterlambatan ({{ $rental->returnRecord->selisihHariTerlambat }} hari)</option>
                                    <option value="Kerusakan" {{ $rental->returnRecord->kondisiAlat === 'Rusak' ? 'selected' : '' }}>Kerusakan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Nominal Denda (Rp)</label>
                                <input type="number" name="jumlahDenda" step="any" min="0" placeholder="Contoh: 50000" required class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Alasan Denda</label>
                            <input type="text" name="alasan" placeholder="Contoh: Terlambat 1 hari pengembalian / Goresan pada lensa depan" required class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500">
                        </div>

                        <div class="text-[11px] text-amber-800 bg-amber-50 p-2.5 rounded-lg border border-amber-200 flex items-start">
                            <svg class="w-3.5 h-3.5 mr-1.5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>
                                <strong>Aturan PRD:</strong> Jika denda ditambahkan pada pesanan yang sebelumnya Lunas, status pembayaran otomatis dikembalikan menjadi <strong>BelumBayar</strong> sampai denda dilunasi.
                            </span>
                        </div>

                        <div class="pt-1">
                            <button type="submit" class="py-2 px-4 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                Tambahkan Denda
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Panel 3: Pencatatan Pembayaran Manual Kasir (payments) -->
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Pencatatan Pembayaran Manual Kasir</h3>
                        <p class="text-[11px] text-gray-500">Kelola pelunasan tunai, QRIS, atau transfer bank</p>
                    </div>

                    <div>
                        @if($rental->isPaymentLunas())
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Status: LUNAS
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                Status: BELUM BAYAR
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Financial Summary Box -->
                @php
                    $totalTagihan = (float)$rental->totalBiaya;
                    $totalDibayarLunas = (float)$rental->payments()->where('statusPembayaran', 'Lunas')->where('terverifikasi', true)->sum('jumlahDibayar');
                    $sisaTagihan = max(0, $totalTagihan - $totalDibayarLunas);
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-gray-50 rounded-xl text-xs">
                    <div>
                        <span class="text-[10px] text-gray-400 uppercase font-bold">{{ $rental->statusPenyewaan === 'Selesai' ? 'Total Tagihan' : 'Total Tagihan (Termasuk Denda)' }}</span>
                        <div class="text-base font-extrabold text-gray-900 mt-0.5">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-400 uppercase font-bold">Sudah Terbayar (Lunas & Terverifikasi)</span>
                        <div class="text-base font-extrabold text-emerald-600 mt-0.5">Rp {{ number_format($totalDibayarLunas, 0, ',', '.') }}</div>
                    </div>
                    <div>
                        <span class="text-[10px] text-gray-400 uppercase font-bold">Sisa Tagihan</span>
                        <div class="text-base font-extrabold text-red-600 mt-0.5">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</div>
                    </div>
                </div>

                <!-- Payment History Table -->
                <div class="overflow-x-auto border border-gray-100 rounded-xl">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 text-gray-500 text-[10px] uppercase">
                            <tr>
                                <th class="py-2.5 px-3">Metode</th>
                                <th class="py-2.5 px-3">Jumlah Dibayar</th>
                                <th class="py-2.5 px-3">Tanggal</th>
                                <th class="py-2.5 px-3">Status</th>
                                <th class="py-2.5 px-3">Verifikasi</th>
                                <th class="py-2.5 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($rental->payments as $payment)
                                <tr>
                                    <td class="py-3 px-3 font-semibold text-gray-900">
                                        {{ $payment->metode }}
                                    </td>
                                    <td class="py-3 px-3 font-bold text-gray-900">
                                        Rp {{ number_format($payment->jumlahDibayar, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3 text-gray-600">
                                        {{ $payment->tanggalPembayaran->format('d/m/Y') }}
                                    </td>
                                    <td class="py-3 px-3">
                                        @if($payment->statusPembayaran === 'Lunas')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700">Lunas</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700">BelumBayar</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3">
                                        @if($payment->terverifikasi)
                                            <span class="text-emerald-700 text-[11px] font-semibold flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                Terverifikasi
                                            </span>
                                        @else
                                            <span class="text-amber-700 text-[11px] font-semibold">
                                                Belum Terverifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <div class="inline-flex items-center space-x-1.5">
                                            @if(! $payment->terverifikasi || $payment->statusPembayaran !== 'Lunas')
                                                <form action="{{ route('admin.payments.verify', $payment->idPayment) }}" method="POST" onsubmit="return confirm('Tandai pembayaran sebesar Rp {{ number_format($payment->jumlahDibayar, 0, ',', '.') }} ini sebagai Terverifikasi & Lunas?');">
                                                    @csrf
                                                    <button type="submit" class="px-2 py-1 text-[10px] font-bold bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-2xs transition">
                                                        Tandai Lunas
                                                    </button>
                                                </form>
                                            @endif

                                            @if($rental->statusPenyewaan !== 'Selesai')
                                                <form action="{{ route('admin.payments.destroy', $payment->idPayment) }}" method="POST" onsubmit="return confirm('Hapus catatan pembayaran Rp {{ number_format($payment->jumlahDibayar, 0, ',', '.') }} ini?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2 py-1 text-[10px] font-semibold text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus catatan pembayaran">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-gray-400 text-xs">
                                        Belum ada riwayat pembayaran yang dicatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Form Record New Payment -->
                @if($sisaTagihan > 0)
                    <form action="{{ route('admin.rentals.payments.store', $rental->idRental) }}" method="POST" class="p-4 bg-gray-50 rounded-xl space-y-3">
                        @csrf
                        <div class="text-xs font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Catat Pembayaran Masuk
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Metode Pembayaran</label>
                                <select name="metode" id="metodePay" required class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <option value="Tunai">Tunai (Cash)</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="TransferBank">Transfer Bank</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Jumlah Dibayar (Rp)</label>
                                <input type="number" name="jumlahDibayar" value="{{ (int)$sisaTagihan }}" min="1" max="{{ (int)$sisaTagihan }}" step="any" required class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <p class="text-[10px] text-gray-400 mt-0.5">Maksimal: Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Tanggal Pembayaran</label>
                                <input type="date" name="tanggalPembayaran" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <input type="hidden" name="statusPembayaran" value="Lunas">
                        <input type="hidden" name="terverifikasi" value="1">

                        <div class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-center justify-between text-xs">
                            <div class="flex items-center space-x-2 text-emerald-800 font-medium">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Status Pembayaran: <span class="font-bold">Otomatis Ditandai Lunas & Terverifikasi</span></span>
                            </div>
                            <span class="px-2.5 py-0.5 bg-emerald-600 text-white text-[10px] font-bold rounded">LUNAS</span>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                Simpan Catatan Pembayaran
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-emerald-900">Tagihan Sudah Lunas Penuh (Sisa Tagihan: Rp 0)</div>
                                <p class="text-[11px] text-emerald-700">Form pembayaran ditutup. Jika nanti ada denda saat pengembalian alat, form akan otomatis terbuka kembali.</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 text-[11px] font-bold bg-emerald-600 text-white rounded-lg">LUNAS</span>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function checkLateReturn() {
        const inputDateEl = document.getElementById('tanggalKembaliAktual');
        const kondisiEl = document.getElementById('kondisiAlat');
        if (!inputDateEl || !kondisiEl) return;

        const inputDateVal = inputDateEl.value;
        const kondisiVal = kondisiEl.value;
        const jadwalSelesaiStr = '{{ $rental->tanggalSelesai->format('Y-m-d') }}';

        if (!inputDateVal) return;

        const kembaliDate = new Date(inputDateVal + 'T00:00:00');
        const selesaiDate = new Date(jadwalSelesaiStr + 'T00:00:00');

        const diffTime = kembaliDate - selesaiDate;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        const alertTepatWaktu = document.getElementById('alertTepatWaktu');
        const sectionDendaOtomatis = document.getElementById('sectionDendaOtomatis');
        const judulDendaOtomatis = document.getElementById('judulDendaOtomatis');
        const deskripsiDendaOtomatis = document.getElementById('deskripsiDendaOtomatis');
        const inputAlasanDenda = document.getElementById('inputAlasanDenda');
        const inputJumlahDenda = document.getElementById('inputJumlahDenda');

        const isLate = diffDays > 0;
        const isDamaged = kondisiVal === 'Rusak';

        if (isLate || isDamaged) {
            if (alertTepatWaktu) alertTepatWaktu.classList.add('hidden');
            if (sectionDendaOtomatis) sectionDendaOtomatis.classList.remove('hidden');

            if (isLate && isDamaged) {
                if (judulDendaOtomatis) judulDendaOtomatis.innerText = `Terlambat ${diffDays} Hari & Kondisi Alat Rusak`;
                if (deskripsiDendaOtomatis) deskripsiDendaOtomatis.innerText = `Tanggal pengembalian melebihi jadwal (${diffDays} hari terlambat) dan terdapat kerusakan alat. Form penambahan denda otomatis dimunculkan.`;
                if (inputAlasanDenda && (!inputAlasanDenda.value || inputAlasanDenda.value.includes('Terlambat') || inputAlasanDenda.value.includes('Kerusakan'))) {
                    inputAlasanDenda.value = `Terlambat ${diffDays} hari dan kerusakan alat`;
                }
            } else if (isLate) {
                if (judulDendaOtomatis) judulDendaOtomatis.innerText = `Terlambat ${diffDays} Hari dari Jadwal Pengembalian`;
                if (deskripsiDendaOtomatis) deskripsiDendaOtomatis.innerText = `Tanggal pengembalian melebihi jadwal (${diffDays} hari terlambat). Form penambahan denda otomatis dimunculkan.`;
                if (inputAlasanDenda && (!inputAlasanDenda.value || inputAlasanDenda.value.includes('Terlambat') || inputAlasanDenda.value.includes('Kerusakan'))) {
                    inputAlasanDenda.value = `Keterlambatan ${diffDays} hari pengembalian alat`;
                }
            } else {
                if (judulDendaOtomatis) judulDendaOtomatis.innerText = `Kondisi Alat Rusak`;
                if (deskripsiDendaOtomatis) deskripsiDendaOtomatis.innerText = `Peralatan dikembalikan dalam kondisi rusak. Form penambahan denda otomatis dimunculkan.`;
                if (inputAlasanDenda && (!inputAlasanDenda.value || inputAlasanDenda.value.includes('Terlambat') || inputAlasanDenda.value.includes('Kerusakan'))) {
                    inputAlasanDenda.value = `Kerusakan alat saat pengembalian`;
                }
            }
        } else {
            // Tepat waktu dan kondisi baik -> JANGAN DIMUNCULKAN
            if (alertTepatWaktu) alertTepatWaktu.classList.remove('hidden');
            if (sectionDendaOtomatis) sectionDendaOtomatis.classList.add('hidden');
            if (inputJumlahDenda) inputJumlahDenda.value = '';
            if (inputAlasanDenda) inputAlasanDenda.value = '';
        }
    }

    function toggleVerifyCheckbox() {
        const metode = document.getElementById('metodePay');
        // Both QRIS and Transfer Bank need verification
    }

    document.addEventListener('DOMContentLoaded', function () {
        checkLateReturn();
    });
</script>
@endpush
@endsection


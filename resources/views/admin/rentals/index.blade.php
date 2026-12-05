@extends('layouts.app')

@section('title', 'Persetujuan Pengajuan Sewa - Admin LensaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Page Header (Meraki UI Header Card) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-purple-600 hover:text-purple-800 font-medium">Dashboard Admin</a>
                <span class="text-gray-300">&bull;</span>
                <span class="text-xs text-gray-500">Operasional Transaksi</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mt-1">Persetujuan Pengajuan Sewa</h1>
            <p class="text-xs sm:text-sm text-gray-500">Proses persetujuan atau penolakan pengajuan sewa pelanggan dengan alokasi jadwal stok aman.</p>
        </div>

        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 text-xs font-semibold rounded-xl bg-purple-50 text-purple-700 border border-purple-200">
                Menunggu: {{ $counts['menunggu'] }} Pengajuan
            </span>
        </div>
    </div>

    <!-- Filter Segmented Tabs (Meraki UI Component) -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.rentals.index') }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ !request('keputusan') ? 'bg-purple-600 text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
            Semua ({{ $counts['total'] }})
        </a>
        <a href="{{ route('admin.rentals.index', ['keputusan' => 'Menunggu']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ request('keputusan') === 'Menunggu' ? 'bg-amber-500 text-white shadow-xs' : 'bg-white text-amber-700 hover:bg-amber-50 border border-amber-200' }}">
            Menunggu Persetujuan ({{ $counts['menunggu'] }})
        </a>
        <a href="{{ route('admin.rentals.index', ['keputusan' => 'Disetujui']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ request('keputusan') === 'Disetujui' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-emerald-700 hover:bg-emerald-50 border border-emerald-200' }}">
            Disetujui ({{ $counts['disetujui'] }})
        </a>
        <a href="{{ route('admin.rentals.index', ['keputusan' => 'Ditolak']) }}"
           class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ request('keputusan') === 'Ditolak' ? 'bg-red-600 text-white shadow-xs' : 'bg-white text-red-700 hover:bg-red-50 border border-red-200' }}">
            Ditolak ({{ $counts['ditolak'] }})
        </a>
    </div>

    <!-- Minimalist Data Table (Meraki UI Data Table) -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Daftar Pengajuan Transaksi Sewa</h3>
                <p class="text-[11px] text-gray-500">Persetujuan Admin tidak otomatis mengubah status sewa menjadi 'Disewa' (tetap 'Dipesan' sampai serah terima alat fisik).</p>
            </div>
            <span class="text-xs text-gray-400">Total: {{ $rentals->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 uppercase tracking-wider border-b border-gray-100 text-[10px]">
                        <th class="py-2.5 px-3">Kode Sewa</th>
                        <th class="py-2.5 px-3">Pelanggan</th>
                        <th class="py-2.5 px-3">Peralatan Disewa</th>
                        <th class="py-2.5 px-3">Jadwal Sewa</th>
                        <th class="py-2.5 px-3">Total Biaya</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-3">
                                <div class="font-mono font-bold text-gray-900">#LK-{{ str_pad($rental->idRental, 4, '0', STR_PAD_LEFT) }}</div>
                                <div class="text-[10px] text-gray-400">{{ $rental->created_at ? $rental->created_at->format('d/m/Y H:i') : '-' }}</div>
                            </td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-gray-900">{{ $rental->customer->nama ?? 'Pelanggan' }}</div>
                                <div class="text-[10px] text-gray-500 font-mono">NIK: {{ $rental->customer->nik ?? '-' }}</div>
                                <div class="text-[10px] text-purple-600 font-mono">Kode: {{ $rental->customer->user->namaPengguna ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3">
                                @foreach($rental->rentalDetails as $detail)
                                    <div class="font-medium text-gray-800">
                                        {{ $detail->equipment->nama ?? 'Unit Alat' }}
                                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-gray-100 text-gray-600 font-bold ml-1">x{{ $detail->jumlah }}</span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="py-3 px-3 text-gray-600 text-[11px]">
                                <div class="font-medium text-gray-900">
                                    {{ $rental->tanggalMulai->format('d M Y') }} &rarr; {{ $rental->tanggalSelesai->format('d M Y') }}
                                </div>
                                <div class="text-[10px] text-gray-400">
                                    ({{ max(1, $rental->tanggalMulai->diffInDays($rental->tanggalSelesai) + 1) }} hari)
                                </div>
                            </td>
                            <td class="py-3 px-3 font-semibold text-gray-900">
                                Rp {{ number_format($rental->totalBiaya, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-3">
                                @php
                                    if ($rental->keputusanPengajuan === 'Ditolak') {
                                        $realStatus = 'Ditolak';
                                        $statusClass = 'bg-red-50 text-red-700 border-red-200';
                                    } elseif ($rental->keputusanPengajuan === 'Menunggu') {
                                        $realStatus = 'Menunggu';
                                        $statusClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                    } else {
                                        $realStatus = $rental->statusPenyewaan;
                                        $statusClass = match ($realStatus) {
                                            'Dipesan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'Disewa' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            'Dikembalikan' => 'bg-purple-50 text-purple-700 border-purple-200',
                                            'Selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            default => 'bg-gray-100 text-gray-700 border-gray-200',
                                        };
                                    }
                                @endphp

                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $statusClass }}">
                                    {{ $realStatus }}
                                </span>

                                @if($rental->keputusanPengajuan === 'Ditolak' && $rental->alasanPenolakan)
                                    <div class="text-[10px] text-red-600 mt-1 max-w-xs italic line-clamp-2" title="{{ $rental->alasanPenolakan }}">
                                        "{{ $rental->alasanPenolakan }}"
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center space-x-1.5">
                                    <a href="{{ route('admin.rentals.show', $rental->idRental) }}" class="px-2.5 py-1 text-[11px] font-semibold text-purple-700 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                                        Detail & Operasional
                                    </a>

                                    @if($rental->keputusanPengajuan === 'Menunggu')
                                        <!-- Approve Button -->
                                        <form action="{{ route('admin.rentals.approve', $rental->idRental) }}" method="POST" onsubmit="return confirm('Setujui pengajuan sewa #LK-{{ $rental->idRental }}?');" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-2xs transition">
                                                Setujui
                                            </button>
                                        </form>

                                        <!-- Reject Trigger Button (Opens Modal) -->
                                        <button type="button"
                                                onclick="openRejectModal({{ $rental->idRental }}, '{{ $rental->customer->nama ?? '' }}')"
                                                class="px-2.5 py-1 text-[11px] font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-2xs transition">
                                            Tolak
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 text-xs">
                                Tidak ada pengajuan sewa pada filter ini.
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

<!-- Modal Form Penolakan Pengajuan (Meraki UI Minimalist Modal) -->
<div id="rejectModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-100 space-y-4 animate-in fade-in zoom-in-95 duration-150">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div class="flex items-center space-x-2 text-red-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <h3 class="text-sm font-bold text-gray-900" id="modalTitle">Tolak Pengajuan Sewa</h3>
            </div>
            <button type="button" onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600 text-sm">&times;</button>
        </div>

        <p class="text-xs text-gray-600">
            Sesuai aturan bisnis PRD Bab 3: Admin <strong>wajib mengisi alasan penolakan</strong>, dan sistem otomatis melepaskan alokasi stok agar kembali tersedia untuk pelanggan lain.
        </p>

        <form id="rejectForm" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="alasanPenolakan" class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea name="alasanPenolakan"
                          id="alasanPenolakan"
                          rows="3"
                          required
                          placeholder="Jelaskan alasan penolakan (misal: Jadwal bentrok pemeliharaan alat, identitas peminjam belum terverifikasi, dll.)..."
                          class="w-full px-3 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500 transition"></textarea>
            </div>

            <div class="pt-2 border-t border-gray-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeRejectModal()" class="px-3.5 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-xs transition">
                    Tolak Pengajuan & Lepas Stok
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openRejectModal(rentalId, customerName) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        const title = document.getElementById('modalTitle');
        const textarea = document.getElementById('alasanPenolakan');

        form.action = '/admin/rentals/' + rentalId + '/reject';
        title.innerText = 'Tolak Pengajuan Sewa #LK-' + rentalId + (customerName ? ' (' + customerName + ')' : '');
        textarea.value = '';

        modal.classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endpush
@endsection


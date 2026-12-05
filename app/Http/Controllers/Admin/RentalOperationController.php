<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\ReturnRecord;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalOperationController extends Controller
{
    /**
     * Display detailed operations and lifecycle management for a rental.
     */
    public function show(Rental $rental): View
    {
        $rental->load([
            'customer.user',
            'rentalDetails.equipment',
            'payments',
            'returnRecord.fines',
        ]);

        return view('admin.rentals.show', compact('rental'));
    }

    /**
     * Handover physical equipment to customer (Dipesan -> Disewa).
     * Per PRD Section 3: Persetujuan Admin tidak otomatis mengubah status menjadi Disewa.
     * Status tetap Dipesan sampai barang diserahkan secara fisik kepada pelanggan.
     */
    public function handover(Rental $rental): RedirectResponse
    {
        if ($rental->keputusanPengajuan !== 'Disetujui') {
            return back()->with('error', "Gagal: Pengajuan sewa #LK-{$rental->idRental} belum disetujui oleh Admin.");
        }

        if ($rental->statusPenyewaan !== 'Dipesan') {
            return back()->with('error', "Gagal: Barang hanya dapat diserahterimakan dari status 'Dipesan'. Status saat ini: {$rental->statusPenyewaan}.");
        }

        $rental->update([
            'statusPenyewaan' => 'Disewa',
        ]);

        return back()->with('success', "Peralatan fisik berhasil diserahterimakan kepada pelanggan {$rental->customer->nama}. Status penyewaan resmi berubah menjadi 'Disewa'.");
    }

    /**
     * Record equipment return with condition and delay calculation.
     * Per PRD Section 3: Status berubah menjadi 'Dikembalikan'.
     * Sistem hanya menghitung selisih hari terlambat, tidak menghitung nominal denda otomatis.
     */
    public function recordReturn(Request $request, Rental $rental): RedirectResponse
    {
        if (! in_array($rental->statusPenyewaan, ['Disewa', 'Dikembalikan'])) {
            return back()->with('error', "Pengembalian hanya dapat dicatat untuk penyewaan yang berstatus 'Disewa'.");
        }

        $request->validate([
            'tanggalKembaliAktual' => ['required', 'date'],
            'kondisiAlat' => ['required', 'in:Baik,Rusak'],
            'keteranganKondisi' => ['nullable', 'string', 'max:255'],
            'jumlahDenda' => ['nullable', 'numeric', 'min:0'],
            'alasanDenda' => ['nullable', 'string', 'max:255'],
        ], [
            'tanggalKembaliAktual.required' => 'Tanggal kembali aktual wajib diisi.',
            'kondisiAlat.required' => 'Pilih kondisi alat saat dikembalikan.',
            'jumlahDenda.min' => 'Nominal denda tidak boleh bernilai negatif.',
        ]);

        $kembali = Carbon::parse($request->input('tanggalKembaliAktual'))->startOfDay();
        $selesai = Carbon::parse($rental->tanggalSelesai)->startOfDay();

        $terlambat = $kembali->gt($selesai);
        $selisihHari = $terlambat ? abs((int) $kembali->diffInDays($selesai)) : 0;

        $returnRecord = ReturnRecord::updateOrCreate(
            ['rental_id' => $rental->idRental],
            [
                'tanggalKembaliAktual' => $request->input('tanggalKembaliAktual'),
                'kondisiAlat' => $request->input('kondisiAlat'),
                'keteranganKondisi' => $request->input('keteranganKondisi'),
                'terlambat' => $terlambat,
                'selisihHariTerlambat' => $selisihHari,
            ]
        );

        $rental->update([
            'statusPenyewaan' => 'Dikembalikan',
        ]);

        // Process fine if submitted directly with the return form (for late return or damaged condition)
        $fineAmount = (float) $request->input('jumlahDenda', 0);
        if (($terlambat || $request->input('kondisiAlat') === 'Rusak') && $fineAmount > 0) {
            $jenisDenda = $terlambat ? 'Keterlambatan' : 'Kerusakan';
            $defaultAlasan = $terlambat
                ? "Keterlambatan {$selisihHari} hari pengembalian alat"
                : "Kerusakan alat saat pengembalian";
            $alasan = trim($request->input('alasanDenda') ?: $defaultAlasan);

            Fine::create([
                'return_record_id' => $returnRecord->idReturn,
                'jenisDenda' => $jenisDenda,
                'jumlahDenda' => $fineAmount,
                'alasan' => $alasan,
            ]);

            // Adjust total rental cost
            $rental->totalBiaya = (float) $rental->totalBiaya + $fineAmount;
            $rental->save();

            return back()->with('success', "Pengembalian alat dicatat. Denda {$jenisDenda} sebesar Rp " . number_format($fineAmount, 0, ',', '.') . " berhasil ditambahkan. Status pesanan otomatis menjadi 'BelumBayar' dengan sisa tagihan denda Rp " . number_format($fineAmount, 0, ',', '.') . ".");
        }

        if ($terlambat || $request->input('kondisiAlat') === 'Rusak') {
            $msg = "Pengembalian alat dicatat. Status sewa: 'Dikembalikan'. ";
            if ($terlambat && $request->input('kondisiAlat') === 'Rusak') {
                $msg .= "Terdeteksi keterlambatan {$selisihHari} hari dan kondisi alat Rusak. Form penambahan denda otomatis dimunculkan di bawah.";
            } elseif ($terlambat) {
                $msg .= "Terdeteksi keterlambatan {$selisihHari} hari. Form penambahan denda otomatis dimunculkan di bawah.";
            } else {
                $msg .= "Kondisi alat Rusak. Form penambahan denda kerusakan otomatis dimunculkan di bawah.";
            }

            return back()->with('info', $msg);
        }

        return back()->with('success', "Pengembalian alat berhasil dicatat dalam kondisi Baik dan Tepat Waktu (Bebas Denda). Status sewa kini: 'Dikembalikan'.");
    }

    /**
     * Input manual fine for late return or damaged equipment.
     * Per PRD Section 3: Denda dan alasan diinput manual oleh Admin.
     * Jika ada denda setelah status Lunas, status pembayaran otomatis dikembalikan menjadi BelumBayar.
     */
    public function storeFine(Request $request, Rental $rental): RedirectResponse
    {
        $returnRecord = $rental->returnRecord;

        if (! $returnRecord) {
            return back()->with('error', "Peralatan belum dicatat pengembaliannya.");
        }

        $request->validate([
            'jenisDenda' => ['required', 'in:Keterlambatan,Kerusakan'],
            'jumlahDenda' => ['required', 'numeric', 'min:0'],
            'alasan' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'jenisDenda.required' => 'Pilih jenis denda.',
            'jumlahDenda.required' => 'Nominal denda wajib diisi.',
            'jumlahDenda.min' => 'Nominal denda tidak boleh bernilai negatif.',
            'alasan.required' => 'Alasan denda wajib diisi.',
        ]);

        $jumlahDenda = (float) $request->input('jumlahDenda');

        Fine::create([
            'return_record_id' => $returnRecord->idReturn,
            'jenisDenda' => $request->input('jenisDenda'),
            'jumlahDenda' => $jumlahDenda,
            'alasan' => trim($request->input('alasan')),
        ]);

        // Adjust total cost of rental
        $rental->totalBiaya = (float) $rental->totalBiaya + $jumlahDenda;
        $rental->save();

        $message = "Denda {$request->input('jenisDenda')} sebesar Rp " . number_format($jumlahDenda, 0, ',', '.') . " berhasil ditambahkan. Status pembayaran pesanan otomatis menjadi 'BelumBayar' dengan sisa tagihan denda Rp " . number_format($jumlahDenda, 0, ',', '.') . ".";

        return back()->with('success', $message);
    }

    /**
     * Record manual payment by Admin.
     * Per PRD Section 3: Status BelumBayar / Lunas.
     * Untuk QRIS atau Transfer Bank, Admin wajib melakukan verifikasi manual sebelum status menjadi Lunas.
     */
    public function storePayment(Request $request, Rental $rental): RedirectResponse
    {
        $totalTagihan = (float) $rental->totalBiaya;
        $totalPaidLunas = (float) $rental->payments()
            ->where('statusPembayaran', 'Lunas')
            ->where('terverifikasi', true)
            ->sum('jumlahDibayar');
        $sisaTagihan = max(0, $totalTagihan - $totalPaidLunas);

        if ($sisaTagihan <= 0) {
            return back()->with('error', "Gagal: Tagihan untuk penyewaan ini sudah lunas terbayar penuh (Sisa Tagihan: Rp 0). Tidak dapat menambahkan catatan pembayaran lagi.");
        }

        $request->validate([
            'metode' => ['required', 'in:Tunai,QRIS,TransferBank'],
            'jumlahDibayar' => ['required', 'numeric', 'min:1', 'max:' . $sisaTagihan],
            'tanggalPembayaran' => ['required', 'date'],
            'statusPembayaran' => ['nullable', 'in:BelumBayar,Lunas'],
            'terverifikasi' => ['nullable', 'boolean'],
        ], [
            'metode.required' => 'Pilih metode pembayaran.',
            'jumlahDibayar.required' => 'Jumlah dibayar wajib diisi.',
            'jumlahDibayar.max' => 'Jumlah pembayaran tidak boleh melebihi sisa tagihan (Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
            'tanggalPembayaran.required' => 'Tanggal pembayaran wajib diisi.',
        ]);

        $metode = $request->input('metode');
        $statusInput = $request->input('statusPembayaran', 'Lunas');

        if ($statusInput === 'Lunas') {
            $terverifikasi = true;
            $statusPembayaran = 'Lunas';
        } else {
            $terverifikasi = false;
            $statusPembayaran = 'BelumBayar';
        }

        Payment::create([
            'rental_id' => $rental->idRental,
            'metode' => $metode,
            'jumlahDibayar' => $request->input('jumlahDibayar'),
            'tanggalPembayaran' => $request->input('tanggalPembayaran'),
            'statusPembayaran' => $statusPembayaran,
            'terverifikasi' => $terverifikasi,
        ]);

        $infoMsg = "Catatan pembayaran {$metode} sebesar Rp " . number_format($request->input('jumlahDibayar'), 0, ',', '.') . " berhasil disimpan dan ditandai Sudah Bayar (Lunas).";

        return back()->with('success', $infoMsg);
    }

    /**
     * Perform manual verification for QRIS / Transfer Bank payments.
     */
    public function verifyPayment(Payment $payment): RedirectResponse
    {
        $payment->update([
            'terverifikasi' => true,
            'statusPembayaran' => 'Lunas',
        ]);

        return back()->with('success', "Pembayaran via {$payment->metode} sebesar Rp " . number_format($payment->jumlahDibayar, 0, ',', '.') . " telah diverifikasi manual dan berstatus LUNAS.");
    }

    /**
     * Delete an accidental or duplicate payment record.
     */
    public function destroyPayment(Payment $payment): RedirectResponse
    {
        $amount = (float) $payment->jumlahDibayar;
        $metode = $payment->metode;
        $payment->delete();

        return back()->with('success', "Catatan pembayaran {$metode} sebesar Rp " . number_format($amount, 0, ',', '.') . " berhasil dihapus.");
    }

    /**
     * Complete the rental transaction with final status 'Selesai'.
     * Condition: Equipment is returned ('Dikembalikan') and payment is fully paid ('Lunas').
     */
    public function complete(Rental $rental): RedirectResponse
    {
        if ($rental->statusPenyewaan !== 'Dikembalikan') {
            return back()->with('error', "Transaksi belum dapat diselesaikan: Peralatan belum dicatat dikembalikan (status saat ini: '{$rental->statusPenyewaan}').");
        }

        if (! $rental->isPaymentLunas()) {
            return back()->with('error', "Transaksi belum dapat diselesaikan: Pembayaran belum lunas atau belum terverifikasi secara penuh.");
        }

        $rental->update([
            'statusPenyewaan' => 'Selesai',
        ]);

        return back()->with('success', "Transaksi sewa #LK-{$rental->idRental} BERHASIL DISELESAIKAN (Status: Selesai). Seluruh kewajiban alat dan finansial telah terpenuhi.");
    }
}

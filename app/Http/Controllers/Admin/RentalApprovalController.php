<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalApprovalController extends Controller
{
    /**
     * Display a listing of rentals for Admin approval management.
     */
    public function index(Request $request): View
    {
        $query = Rental::with(['customer.user', 'rentalDetails.equipment', 'payments'])->latest();

        // Filter by decision status
        if ($request->filled('keputusan')) {
            $query->where('keputusanPengajuan', $request->input('keputusan'));
        }

        // Filter by rental status
        if ($request->filled('status')) {
            $query->where('statusPenyewaan', $request->input('status'));
        }

        // Search by customer name or ID
        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->whereHas('customer', function ($cq) use ($keyword) {
                    $cq->where('nama', 'like', "%{$keyword}%")
                       ->orWhere('nik', 'like', "%{$keyword}%");
                })->orWhere('idRental', 'like', "%{$keyword}%");
            });
        }

        $rentals = $query->paginate(12)->withQueryString();

        $counts = [
            'total' => Rental::count(),
            'menunggu' => Rental::where('keputusanPengajuan', 'Menunggu')->count(),
            'disetujui' => Rental::where('keputusanPengajuan', 'Disetujui')->count(),
            'ditolak' => Rental::where('keputusanPengajuan', 'Ditolak')->count(),
        ];

        return view('admin.rentals.index', compact('rentals', 'counts'));
    }

    /**
     * Approve a rental request.
     * Per PRD Section 3: Persetujuan Admin tidak otomatis mengubah status menjadi Disewa.
     * Status tetap 'Dipesan' sampai barang diserahkan secara fisik kepada pelanggan.
     */
    public function approve(Rental $rental): RedirectResponse
    {
        if ($rental->keputusanPengajuan === 'Disetujui') {
            return back()->with('info', "Pengajuan sewa #LK-{$rental->idRental} sudah disetujui sebelumnya.");
        }

        $rental->update([
            'keputusanPengajuan' => 'Disetujui',
            'alasanPenolakan' => null,
            // statusPenyewaan stays 'Dipesan' per PRD Section 3
        ]);

        return back()->with('success', "Pengajuan sewa #LK-{$rental->idRental} untuk {$rental->customer->nama} BERHASIL DISETUJUI. Status sewa tetap 'Dipesan' sampai serah terima fisik.");
    }

    /**
     * Reject a rental request with a required reason.
     * Per PRD Section 3: Admin wajib mengisi alasan penolakan,
     * dan sistem otomatis melepaskan alokasi agar stok tersedia kembali.
     */
    public function reject(Request $request, Rental $rental): RedirectResponse
    {
        $request->validate([
            'alasanPenolakan' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'alasanPenolakan.required' => 'Wajib mengisi alasan penolakan pengajuan sewa.',
            'alasanPenolakan.min' => 'Alasan penolakan minimal 3 karakter.',
        ]);

        $rental->update([
            'keputusanPengajuan' => 'Ditolak',
            'alasanPenolakan' => trim($request->input('alasanPenolakan')),
        ]);

        return back()->with('success', "Pengajuan sewa #LK-{$rental->idRental} DITOLAK dengan alasan: '{$rental->alasanPenolakan}'. Alokasi stok telah otomatis dilepaskan kembali.");
    }
}


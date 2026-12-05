<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Rental;
use App\Models\RentalDetail;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PelangganController extends Controller
{
    /**
     * Display the Pelanggan portal showing only their own data.
     */
    public function dashboard(Request $request): View
    {
        $user = Auth::user();
        $customer = $user->customer;

        // Customer can strictly only view their own rentals
        $rentals = $customer
            ? $customer->rentals()->with(['rentalDetails.equipment', 'payments', 'returnRecord'])->latest()->paginate(10)
            : collect();

        return view('pelanggan.dashboard', compact('user', 'customer', 'rentals'));
    }

    /**
     * Show form to submit a new rental request.
     */
    public function createRental(Request $request): View
    {
        $selectedEquipmentId = $request->query('equipment_id');
        $prefilledStart = $request->query('tanggal_mulai');
        $prefilledEnd = $request->query('tanggal_selesai');

        $equipments = Equipment::where('tampilDiKatalog', true)
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        $selectedEquipment = $selectedEquipmentId
            ? Equipment::find($selectedEquipmentId)
            : null;

        return view('pelanggan.rentals.create', compact(
            'equipments',
            'selectedEquipment',
            'prefilledStart',
            'prefilledEnd'
        ));
    }

    /**
     * Store a new rental submission with double-booking prevention logic.
     * Per PRD Section 3: Status awal 'Dipesan', keputusan 'Menunggu'.
     * Validasi double booking dilakukan sesaat sebelum data disimpan ke database.
     */
    public function storeRental(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $customer = $user->customer;

        if (! $customer) {
            abort(403, 'Profil pelanggan tidak ditemukan untuk akun ini.');
        }

        $request->validate([
            'equipment_id' => ['required', 'exists:equipments,idEquipment'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'equipment_id.required' => 'Pilih peralatan yang ingin disewa.',
            'equipment_id.exists' => 'Peralatan yang dipilih tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai sewa wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai sewa wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai sewa harus sama atau setelah tanggal mulai sewa.',
            'jumlah.required' => 'Jumlah unit sewa wajib diisi.',
            'jumlah.min' => 'Jumlah unit sewa minimal 1.',
        ]);

        return DB::transaction(function () use ($request, $customer) {
            $equipment = Equipment::where('idEquipment', $request->input('equipment_id'))
                ->lockForUpdate()
                ->firstOrFail();

            $startDate = $request->input('tanggal_mulai');
            $endDate = $request->input('tanggal_selesai');
            $jumlah = (int) $request->input('jumlah');

            // 1. Double Booking Prevention: Check available stock right before insert
            $availableStock = $equipment->getAvailableStock($startDate, $endDate);

            if ($availableStock < $jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => "Pencegahan Double Booking: Stok '{$equipment->nama}' tidak mencukupi untuk rentang tanggal tersebut. Sisa unit tersedia: {$availableStock} unit.",
                ]);
            }

            // 2. Calculate duration and total cost
            $startCarbon = Carbon::parse($startDate);
            $endCarbon = Carbon::parse($endDate);
            $durasiHari = max(1, $startCarbon->diffInDays($endCarbon) + 1);

            $hargaSatuan = $equipment->hargaSewa;
            $subtotal = $hargaSatuan * $jumlah * $durasiHari;
            $totalBiaya = $subtotal;

            // 3. Create Rental with initial state 'Dipesan' and decision 'Menunggu' (PRD Section 3)
            $rental = Rental::create([
                'customer_id' => $customer->idCustomer,
                'tanggalMulai' => $startDate,
                'tanggalSelesai' => $endDate,
                'totalBiaya' => $totalBiaya,
                'statusPenyewaan' => 'Dipesan',
                'keputusanPengajuan' => 'Menunggu',
                'alasanPenolakan' => null,
            ]);

            // 4. Create Rental Detail
            RentalDetail::create([
                'rental_id' => $rental->idRental,
                'equipment_id' => $equipment->idEquipment,
                'jumlah' => $jumlah,
                'hargaSewaSatuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ]);

            return redirect()->route('pelanggan.dashboard')
                ->with('success', "Pengajuan sewa #LK-{$rental->idRental} berhasil dibuat dengan status awal 'Dipesan' (Menunggu persetujuan Admin).");
        });
    }

    /**
     * View detail of a specific rental (protected by customer.own middleware).
     */
    public function showRental(Rental $rental): View
    {
        // Load relationship details
        $rental->load(['customer.user', 'rentalDetails.equipment', 'payments', 'returnRecord.fines']);

        return view('pelanggan.rental-detail', compact('rental'));
    }
}

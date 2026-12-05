<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\View\View;

class OwnerController extends Controller
{
    /**
     * Display Owner read-only monitoring dashboard.
     */
    public function dashboard(): View
    {
        $stats = [
            'total_pelanggan' => Customer::count(),
            'total_alat' => Equipment::count(),
            'total_penyewaan' => Rental::count(),
            'total_pendapatan' => Payment::where('statusPembayaran', 'Lunas')->sum('jumlahDibayar'),
            'sewa_berlangsung' => Rental::where('statusPenyewaan', 'Disewa')->count(),
            'sewa_selesai' => Rental::where('statusPenyewaan', 'Selesai')->count(),
        ];

        // Owner gets full visibility of all customers including NIK for tracking purposes
        $customers = Customer::with(['user', 'rentals'])->latest()->paginate(15);
        $recentRentals = Rental::with(['customer', 'equipments', 'payments'])->latest()->take(10)->get();

        return view('owner.dashboard', compact('stats', 'customers', 'recentRentals'));
    }
}


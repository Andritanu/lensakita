<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the Admin operational dashboard.
     */
    public function dashboard(): View
    {
        $stats = [
            'total_pelanggan' => Customer::count(),
            'total_alat' => Equipment::count(),
            'total_sewa' => Rental::count(),
            'sewa_menunggu' => Rental::where('keputusanPengajuan', 'Menunggu')->count(),
            'sewa_aktif' => Rental::where('statusPenyewaan', 'Disewa')->count(),
        ];

        $customers = Customer::with('user', 'rentals')->latest()->paginate(10);

        return view('admin.dashboard', compact('stats', 'customers'));
    }

    /**
     * Store and generate a new Pelanggan account with access code.
     */
    public function storeCustomer(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'digits_between:16,20'],
            'custom_kode' => ['nullable', 'string', 'min:4', 'max:20', 'unique:users,namaPengguna'],
        ], [
            'nama.required' => 'Nama lengkap pelanggan wajib diisi.',
            'nik.required' => 'NIK pelanggan wajib diisi.',
            'nik.digits_between' => 'NIK harus berisi antara 16 sampai 20 digit angka.',
            'custom_kode.unique' => 'Kode akses tersebut sudah digunakan oleh pelanggan lain.',
        ]);

        // Generate unique access code if not provided
        $kodeAkses = $request->filled('custom_kode')
            ? strtoupper(trim($request->input('custom_kode')))
            : 'LK-' . strtoupper(Str::random(6));

        // Ensure uniqueness if auto-generated
        while (User::where('namaPengguna', $kodeAkses)->exists()) {
            $kodeAkses = 'LK-' . strtoupper(Str::random(6));
        }

        DB::transaction(function () use ($request, $kodeAkses) {
            $user = User::create([
                'namaPengguna' => $kodeAkses,
                'kredensialHash' => Hash::make($kodeAkses),
                'role' => 'Pelanggan',
            ]);

            Customer::create([
                'user_id' => $user->idUser,
                'nama' => $request->input('nama'),
                'nik' => $request->input('nik'),
            ]);
        });

        return redirect()->route('admin.dashboard')
            ->with('generated_code', $kodeAkses)
            ->with('generated_customer', $request->input('nama'))
            ->with('success', "Akun pelanggan berhasil dibuat! Kode Akses untuk {$request->input('nama')} adalah: {$kodeAkses}");
    }
}


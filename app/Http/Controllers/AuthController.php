<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the dynamic login page.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            return match ($user->role) {
                'Admin' => redirect()->route('admin.dashboard'),
                'Owner' => redirect()->route('owner.dashboard'),
                'Pelanggan' => redirect()->route('katalog.index'),
                default => redirect('/'),
            };
        }

        return view('auth.login');
    }

    /**
     * Handle login submission for Pelanggan, Admin, and Owner.
     */
    public function login(Request $request): RedirectResponse
    {
        $loginType = $request->input('login_type', 'pelanggan');

        if ($loginType === 'pelanggan') {
            $request->validate([
                'kodeAkses' => ['required', 'string'],
            ], [
                'kodeAkses.required' => 'Silakan masukkan Kode Akses Anda.',
            ]);

            $kodeAkses = trim($request->input('kodeAkses'));

            // Look up customer user account by access code
            $user = User::where('role', 'Pelanggan')
                ->where('namaPengguna', $kodeAkses)
                ->first();

            if ($user && Hash::check($kodeAkses, $user->kredensialHash)) {
                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                $customerName = $user->customer ? $user->customer->nama : $user->namaPengguna;

                return redirect()->intended(route('katalog.index'))
                    ->with('success', "Selamat datang kembali, {$customerName}!");
            }

            return back()
                ->withInput($request->only('kodeAkses', 'login_type'))
                ->withErrors([
                    'kodeAkses' => 'Kode Akses tidak valid atau belum terdaftar. Silakan hubungi Admin LensaKita.',
                ]);
        }

        // Admin / Owner login
        $request->validate([
            'namaPengguna' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'namaPengguna.required' => 'Silakan masukkan Username Anda.',
            'password.required' => 'Silakan masukkan Password Anda.',
        ]);

        $username = trim($request->input('namaPengguna'));
        $password = $request->input('password');

        $user = User::whereIn('role', ['Admin', 'Owner'])
            ->where('namaPengguna', $username)
            ->first();

        if ($user && Hash::check($password, $user->kredensialHash)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            if ($user->role === 'Admin') {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', "Selamat datang di Portal Operasional, {$user->namaPengguna}!");
            }

            return redirect()->intended(route('owner.dashboard'))
                ->with('success', "Selamat datang di Dashboard Pengawasan Owner, {$user->namaPengguna}!");
        }

        return back()
            ->withInput($request->only('namaPengguna', 'login_type'))
            ->withErrors([
                'namaPengguna' => 'Username atau password yang Anda masukkan salah, atau bukan akun Admin/Owner.',
            ]);
    }

    /**
     * Log out the current user session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Anda telah berhasil keluar dari sistem LensaKita.');
    }

    /**
     * Show the customer registration form.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            return match ($user->role) {
                'Admin' => redirect()->route('admin.dashboard'),
                'Owner' => redirect()->route('owner.dashboard'),
                'Pelanggan' => redirect()->route('katalog.index'),
                default => redirect('/'),
            };
        }

        return view('auth.register');
    }

    /**
     * Handle public customer registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:customers,nik'],
            'custom_kode' => ['nullable', 'string', 'min:3', 'max:30', 'unique:users,namaPengguna'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus berupa 16 digit angka sesuai KTP.',
            'nik.unique' => 'NIK ini sudah terdaftar. Silakan masuk menggunakan kode akses Anda.',
            'custom_kode.unique' => 'Kode akses tersebut sudah dipakai pelanggan lain. Silakan pilih kode lain.',
            'custom_kode.min' => 'Kode akses minimal 3 karakter.',
            'custom_kode.max' => 'Kode akses maksimal 30 karakter.',
        ]);

        $kodeAkses = $request->filled('custom_kode')
            ? strtoupper(trim($request->input('custom_kode')))
            : 'LK-' . strtoupper(Str::random(6));

        while (User::where('namaPengguna', $kodeAkses)->exists()) {
            $kodeAkses = 'LK-' . strtoupper(Str::random(6));
        }

        $user = DB::transaction(function () use ($request, $kodeAkses) {
            $user = User::create([
                'namaPengguna' => $kodeAkses,
                'kredensialHash' => Hash::make($kodeAkses),
                'role' => 'Pelanggan',
            ]);

            Customer::create([
                'user_id' => $user->idUser,
                'nama' => trim($request->input('nama')),
                'nik' => trim($request->input('nik')),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('katalog.index')
            ->with('success', "Pendaftaran Berhasil! Selamat datang, {$request->input('nama')}. Simpan Kode Akses Anda: {$kodeAkses} untuk masuk kembali kapan saja.");
    }
}


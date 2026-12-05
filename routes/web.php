<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\RentalApprovalController;
use App\Http\Controllers\Admin\RentalOperationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - LensaKita
|--------------------------------------------------------------------------
*/

// Redirect root to role dashboard if authenticated, or login page if guest
Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'Owner' => redirect()->route('owner.dashboard'),
            'Pelanggan' => redirect()->route('katalog.index'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Katalog Pelanggan (dapat diakses saat login)
Route::middleware('auth')->group(function () {
    Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');
});

/*
|--------------------------------------------------------------------------
| Role: Admin (Full CRUD Operasional)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('customers.store');

    // CRUD Kategori
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // CRUD Peralatan Fotografi
    Route::get('/equipments', [EquipmentController::class, 'index'])->name('equipments.index');
    Route::get('/equipments/create', [EquipmentController::class, 'create'])->name('equipments.create');
    Route::post('/equipments', [EquipmentController::class, 'store'])->name('equipments.store');
    Route::get('/equipments/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipments.edit');
    Route::put('/equipments/{equipment}', [EquipmentController::class, 'update'])->name('equipments.update');
    Route::delete('/equipments/{equipment}', [EquipmentController::class, 'destroy'])->name('equipments.destroy');

    // Persetujuan & Penolakan Sewa (Approve / Reject)
    Route::get('/rentals', [RentalApprovalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals/{rental}/approve', [RentalApprovalController::class, 'approve'])->name('rentals.approve');
    Route::post('/rentals/{rental}/reject', [RentalApprovalController::class, 'reject'])->name('rentals.reject');

    // Operasional Siklus Transaksi: Serah Terima, Pengembalian, Denda, Pembayaran Manual, Selesai
    Route::get('/rentals/{rental}', [RentalOperationController::class, 'show'])->name('rentals.show');
    Route::post('/rentals/{rental}/handover', [RentalOperationController::class, 'handover'])->name('rentals.handover');
    Route::post('/rentals/{rental}/return', [RentalOperationController::class, 'recordReturn'])->name('rentals.return');
    Route::post('/rentals/{rental}/fines', [RentalOperationController::class, 'storeFine'])->name('rentals.fines.store');
    Route::post('/rentals/{rental}/payments', [RentalOperationController::class, 'storePayment'])->name('rentals.payments.store');
    Route::post('/payments/{payment}/verify', [RentalOperationController::class, 'verifyPayment'])->name('payments.verify');
    Route::delete('/payments/{payment}', [RentalOperationController::class, 'destroyPayment'])->name('payments.destroy');
    Route::post('/rentals/{rental}/complete', [RentalOperationController::class, 'complete'])->name('rentals.complete');
});

/*
|--------------------------------------------------------------------------
| Role: Owner (Strictly Read-Only, visibilitas identitas pelanggan termasuk NIK)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Owner', 'owner.readonly'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Role: Pelanggan (Hanya dapat melihat data dan riwayat miliknya sendiri)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Pelanggan', 'customer.own'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PelangganController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', fn () => redirect()->route('katalog.index'))->name('katalog');

    // Pengajuan Sewa oleh Pelanggan
    Route::get('/rentals/create', [PelangganController::class, 'createRental'])->name('rentals.create');
    Route::post('/rentals', [PelangganController::class, 'storeRental'])->name('rentals.store');

    Route::get('/rentals/{rental}', [PelangganController::class, 'showRental'])->name('rentals.show');
});

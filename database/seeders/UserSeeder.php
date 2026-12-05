<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\RentalDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin (CRUD Penuh Operasional)
        User::updateOrCreate(
            ['namaPengguna' => 'admin'],
            [
                'kredensialHash' => Hash::make('admin123'),
                'role' => 'Admin',
            ]
        );

        // 2. Akun Owner (Read-Only & Visibilitas NIK Pelanggan)
        User::updateOrCreate(
            ['namaPengguna' => 'owner'],
            [
                'kredensialHash' => Hash::make('owner123'),
                'role' => 'Owner',
            ]
        );

        // 3. Akun Pelanggan Demo (Login menggunakan Kode Akses: LK-DEMO01)
        $kodeAkses = 'LK-DEMO01';
        $userPelanggan = User::updateOrCreate(
            ['namaPengguna' => $kodeAkses],
            [
                'kredensialHash' => Hash::make($kodeAkses),
                'role' => 'Pelanggan',
            ]
        );

        $customer = Customer::updateOrCreate(
            ['user_id' => $userPelanggan->idUser],
            [
                'nama' => 'Budi Pratama',
                'nik' => '3201234567890001',
            ]
        );

        // 4. Sample Category & Equipment untuk demonstrasi data
        $kategoriKamera = Category::firstOrCreate(['namaKategori' => 'Kamera']);
        $kategoriLensa = Category::firstOrCreate(['namaKategori' => 'Lensa']);

        $alat1 = Equipment::firstOrCreate(
            ['nama' => 'Sony Alpha A7 IV Mirrorless'],
            [
                'category_id' => $kategoriKamera->idCategory,
                'deskripsi' => 'Kamera hybrid profesional resolusi 33MP 4K 60fps.',
                'gambar' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=800&q=80',
                'hargaSewa' => 350000.00,
                'stok' => 4,
                'tampilDiKatalog' => true,
            ]
        );

        $alat2 = Equipment::firstOrCreate(
            ['nama' => 'Sony FE 24-70mm f/2.8 GM II'],
            [
                'category_id' => $kategoriLensa->idCategory,
                'deskripsi' => 'Lensa zoom standar aperture konstan f/2.8.',
                'gambar' => 'https://images.unsplash.com/photo-1617005082133-548c4dd27f35?auto=format&fit=crop&w=800&q=80',
                'hargaSewa' => 200000.00,
                'stok' => 3,
                'tampilDiKatalog' => true,
            ]
        );

        // 5. Sample Rental untuk Pelanggan Demo
        if ($customer->rentals()->count() === 0) {
            $rental = Rental::create([
                'customer_id' => $customer->idCustomer,
                'tanggalMulai' => now()->addDays(1)->format('Y-m-d'),
                'tanggalSelesai' => now()->addDays(3)->format('Y-m-d'),
                'totalBiaya' => 550000.00,
                'statusPenyewaan' => 'Dipesan',
                'keputusanPengajuan' => 'Menunggu',
            ]);

            RentalDetail::create([
                'rental_id' => $rental->idRental,
                'equipment_id' => $alat1->idEquipment,
                'jumlah' => 1,
                'hargaSewaSatuan' => 350000.00,
                'subtotal' => 350000.00,
            ]);

            RentalDetail::create([
                'rental_id' => $rental->idRental,
                'equipment_id' => $alat2->idEquipment,
                'jumlah' => 1,
                'hargaSewaSatuan' => 200000.00,
                'subtotal' => 200000.00,
            ]);
        }
    }
}

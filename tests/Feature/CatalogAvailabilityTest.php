<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\RentalDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CatalogAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    protected User $pelanggan;
    protected Customer $customer;
    protected Category $kategoriKamera;
    protected Category $kategoriLensa;
    protected Equipment $kameraSony;
    protected Equipment $kameraHidden;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pelanggan = User::create([
            'namaPengguna' => 'LK-CATALOG01',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Pelanggan',
        ]);

        $this->customer = Customer::create([
            'user_id' => $this->pelanggan->idUser,
            'nama' => 'Penyewa Katalog',
            'nik' => '3201000000009999',
        ]);

        $this->kategoriKamera = Category::create(['namaKategori' => 'Kamera']);
        $this->kategoriLensa = Category::create(['namaKategori' => 'Lensa']);

        // Visible equipment with 2 units in stock
        $this->kameraSony = Equipment::create([
            'category_id' => $this->kategoriKamera->idCategory,
            'nama' => 'Sony FX3 Cinema Line',
            'deskripsi' => 'Full frame cinema camera',
            'hargaSewa' => 500000,
            'stok' => 2,
            'tampilDiKatalog' => true,
        ]);

        // Hidden equipment
        $this->kameraHidden = Equipment::create([
            'category_id' => $this->kategoriKamera->idCategory,
            'nama' => 'Kamera Servis Internal',
            'deskripsi' => 'Khusus internal',
            'hargaSewa' => 100000,
            'stok' => 1,
            'tampilDiKatalog' => false,
        ]);
    }

    public function test_catalog_displays_only_equipment_with_tampil_di_katalog_true(): void
    {
        $response = $this->actingAs($this->pelanggan)->get('/katalog');

        $response->assertStatus(200);
        $response->assertSee('Sony FX3 Cinema Line');
        $response->assertDontSee('Kamera Servis Internal');
    }

    public function test_catalog_search_filter(): void
    {
        Equipment::create([
            'category_id' => $this->kategoriLensa->idCategory,
            'nama' => 'Fujifilm X-T5',
            'deskripsi' => 'APS-C Mirrorless',
            'hargaSewa' => 200000,
            'stok' => 3,
            'tampilDiKatalog' => true,
        ]);

        // Search for 'Fujifilm'
        $response = $this->actingAs($this->pelanggan)->get('/katalog?q=Fujifilm');
        $response->assertStatus(200);
        $response->assertSee('Fujifilm X-T5');
        $response->assertDontSee('Sony FX3 Cinema Line');
    }

    public function test_catalog_category_filter(): void
    {
        $lensa = Equipment::create([
            'category_id' => $this->kategoriLensa->idCategory,
            'nama' => 'Sigma 24-70mm f/2.8 Art',
            'hargaSewa' => 150000,
            'stok' => 2,
            'tampilDiKatalog' => true,
        ]);

        // Filter by Lensa category
        $response = $this->actingAs($this->pelanggan)->get("/katalog?category_id={$this->kategoriLensa->idCategory}");
        $response->assertStatus(200);
        $response->assertSee('Sigma 24-70mm f/2.8 Art');
        $response->assertDontSee('Sony FX3 Cinema Line');
    }

    public function test_date_availability_check_calculates_remaining_stock_correctly(): void
    {
        // Total stock of $this->kameraSony is 2 units.
        // Let's create an existing rental booking for 1 unit from 2026-12-01 to 2026-12-05.
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-12-01',
            'tanggalSelesai' => '2026-12-05',
            'totalBiaya' => 2500000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        RentalDetail::create([
            'rental_id' => $rental->idRental,
            'equipment_id' => $this->kameraSony->idEquipment,
            'jumlah' => 1,
            'hargaSewaSatuan' => 500000,
            'subtotal' => 2500000,
        ]);

        // Check availability on overlapping dates (e.g., 2026-12-02 to 2026-12-03)
        // Sisa unit should be 2 - 1 = 1 unit
        $response = $this->actingAs($this->pelanggan)->get('/katalog?tanggal_mulai=2026-12-02&tanggal_selesai=2026-12-03');
        $response->assertStatus(200);
        $response->assertSee('Sisa 1 Unit');
        $response->assertSee('Tersedia 1 dari 2 unit fisik');

        // Now book the remaining 1 unit as well on overlapping date
        $rental2 = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-12-02',
            'tanggalSelesai' => '2026-12-04',
            'totalBiaya' => 1500000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Menunggu',
        ]);

        RentalDetail::create([
            'rental_id' => $rental2->idRental,
            'equipment_id' => $this->kameraSony->idEquipment,
            'jumlah' => 1,
            'hargaSewaSatuan' => 500000,
            'subtotal' => 1500000,
        ]);

        // Now on 2026-12-03, both units are occupied! (Sisa 0)
        $responseFull = $this->actingAs($this->pelanggan)->get('/katalog?tanggal_mulai=2026-12-03&tanggal_selesai=2026-12-03');
        $responseFull->assertStatus(200);
        $responseFull->assertSee('Penuh / Tersewa');
        $responseFull->assertSee('Jadwal Penuh');

        // But on a non-overlapping date (e.g. 2026-12-10 to 2026-12-12), all 2 units are available!
        $responseFree = $this->actingAs($this->pelanggan)->get('/katalog?tanggal_mulai=2026-12-10&tanggal_selesai=2026-12-12');
        $responseFree->assertStatus(200);
        $responseFree->assertSee('Sisa 2 Unit');
    }

    public function test_rejected_rental_does_not_block_stock(): void
    {
        // Create a rental with keputusanPengajuan = 'Ditolak'
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-12-01',
            'tanggalSelesai' => '2026-12-05',
            'totalBiaya' => 5000000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Ditolak',
            'alasanPenolakan' => 'Jadwal konflik',
        ]);

        RentalDetail::create([
            'rental_id' => $rental->idRental,
            'equipment_id' => $this->kameraSony->idEquipment,
            'jumlah' => 2,
            'hargaSewaSatuan' => 500000,
            'subtotal' => 5000000,
        ]);

        // Since it is rejected, all 2 units must still be available
        $response = $this->actingAs($this->pelanggan)->get('/katalog?tanggal_mulai=2026-12-02&tanggal_selesai=2026-12-03');
        $response->assertStatus(200);
        $response->assertSee('Sisa 2 Unit');
    }
}


<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RentalBookingAndApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $pelanggan1;
    protected Customer $customer1;
    protected User $pelanggan2;
    protected Customer $customer2;
    protected Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'namaPengguna' => 'admin_rentals',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Admin',
        ]);

        $this->pelanggan1 = User::create([
            'namaPengguna' => 'LK-USER01',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Pelanggan',
        ]);
        $this->customer1 = Customer::create([
            'user_id' => $this->pelanggan1->idUser,
            'nama' => 'Penyewa Pertama',
            'nik' => '3201000000000001',
        ]);

        $this->pelanggan2 = User::create([
            'namaPengguna' => 'LK-USER02',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Pelanggan',
        ]);
        $this->customer2 = Customer::create([
            'user_id' => $this->pelanggan2->idUser,
            'nama' => 'Penyewa Kedua',
            'nik' => '3201000000000002',
        ]);

        $category = Category::create(['namaKategori' => 'Kamera']);
        $this->equipment = Equipment::create([
            'category_id' => $category->idCategory,
            'nama' => 'Sony A7 IV',
            'deskripsi' => 'Full frame camera',
            'hargaSewa' => 300000,
            'stok' => 1, // Only 1 unit in stock
            'tampilDiKatalog' => true,
        ]);
    }

    public function test_pelanggan_can_view_rental_booking_form(): void
    {
        $response = $this->actingAs($this->pelanggan1)->get('/pelanggan/rentals/create?equipment_id=' . $this->equipment->idEquipment);
        $response->assertStatus(200);
        $response->assertSee('Form Pengajuan Sewa Peralatan');
        $response->assertSee($this->equipment->nama);
    }

    public function test_pelanggan_can_submit_rental_with_initial_status_dipesan_and_menunggu(): void
    {
        $startDate = Carbon::tomorrow()->format('Y-m-d');
        $endDate = Carbon::tomorrow()->addDays(2)->format('Y-m-d'); // 3 days inclusive

        $response = $this->actingAs($this->pelanggan1)->post('/pelanggan/rentals', [
            'equipment_id' => $this->equipment->idEquipment,
            'tanggal_mulai' => $startDate,
            'tanggal_selesai' => $endDate,
            'jumlah' => 1,
        ]);

        $response->assertRedirect(route('pelanggan.dashboard'));
        $response->assertSessionHas('success');

        $rental = Rental::where('customer_id', $this->customer1->idCustomer)->firstOrFail();
        $this->assertEquals($startDate, $rental->tanggalMulai->format('Y-m-d'));
        $this->assertEquals($endDate, $rental->tanggalSelesai->format('Y-m-d'));
        $this->assertEquals(900000, (int)$rental->totalBiaya);
        $this->assertEquals('Dipesan', $rental->statusPenyewaan);
        $this->assertEquals('Menunggu', $rental->keputusanPengajuan);
        $this->assertNull($rental->alasanPenolakan);

        $this->assertDatabaseHas('rental_details', [
            'rental_id' => $rental->idRental,
            'equipment_id' => $this->equipment->idEquipment,
            'jumlah' => 1,
            'hargaSewaSatuan' => 300000,
            'subtotal' => 900000,
        ]);
    }

    public function test_double_booking_prevention_rejects_overlapping_dates_when_stock_insufficient(): void
    {
        $startDate = Carbon::tomorrow()->format('Y-m-d');
        $endDate = Carbon::tomorrow()->addDays(3)->format('Y-m-d');

        // Customer 1 books the only 1 unit
        $this->actingAs($this->pelanggan1)->post('/pelanggan/rentals', [
            'equipment_id' => $this->equipment->idEquipment,
            'tanggal_mulai' => $startDate,
            'tanggal_selesai' => $endDate,
            'jumlah' => 1,
        ])->assertSessionHas('success');

        // Customer 2 tries to book the same equipment on overlapping dates (e.g. tomorrow + 1 day)
        $overlapStart = Carbon::tomorrow()->addDay()->format('Y-m-d');
        $overlapEnd = Carbon::tomorrow()->addDays(2)->format('Y-m-d');

        $response = $this->actingAs($this->pelanggan2)->post('/pelanggan/rentals', [
            'equipment_id' => $this->equipment->idEquipment,
            'tanggal_mulai' => $overlapStart,
            'tanggal_selesai' => $overlapEnd,
            'jumlah' => 1,
        ]);

        // Must fail validation with double-booking prevention error
        $response->assertSessionHasErrors('jumlah');

        // Verify Customer 2 rental was not saved to database
        $this->assertDatabaseMissing('rentals', [
            'customer_id' => $this->customer2->idCustomer,
        ]);
    }

    public function test_admin_can_approve_rental_keeping_status_dipesan(): void
    {
        $startDate = Carbon::tomorrow()->format('Y-m-d');
        $endDate = Carbon::tomorrow()->addDay()->format('Y-m-d');

        $rental = Rental::create([
            'customer_id' => $this->customer1->idCustomer,
            'tanggalMulai' => $startDate,
            'tanggalSelesai' => $endDate,
            'totalBiaya' => 600000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Menunggu',
        ]);

        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/approve");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Per PRD Section 3: Persetujuan Admin tidak otomatis mengubah status menjadi Disewa. Status tetap Dipesan.
        $this->assertDatabaseHas('rentals', [
            'idRental' => $rental->idRental,
            'keputusanPengajuan' => 'Disetujui',
            'statusPenyewaan' => 'Dipesan',
            'alasanPenolakan' => null,
        ]);
    }

    public function test_admin_rejecting_rental_requires_reason(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer1->idCustomer,
            'tanggalMulai' => '2026-12-01',
            'tanggalSelesai' => '2026-12-03',
            'totalBiaya' => 600000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Menunggu',
        ]);

        // Submit rejection without reason
        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/reject", [
            'alasanPenolakan' => '',
        ]);

        $response->assertSessionHasErrors('alasanPenolakan');
        $this->assertEquals('Menunggu', $rental->fresh()->keputusanPengajuan);
    }

    public function test_admin_can_reject_rental_with_reason_and_stock_is_released(): void
    {
        $startDate = '2026-12-01';
        $endDate = '2026-12-03';

        $rental = Rental::create([
            'customer_id' => $this->customer1->idCustomer,
            'tanggalMulai' => $startDate,
            'tanggalSelesai' => $endDate,
            'totalBiaya' => 600000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Menunggu',
        ]);

        $rental->rentalDetails()->create([
            'equipment_id' => $this->equipment->idEquipment,
            'jumlah' => 1,
            'hargaSewaSatuan' => 300000,
            'subtotal' => 600000,
        ]);

        // While 'Menunggu', available stock is 0
        $this->assertEquals(0, $this->equipment->getAvailableStock($startDate, $endDate));

        // Admin rejects with reason
        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/reject", [
            'alasanPenolakan' => 'Jadwal bentrok dengan jadwal servis berkala kamera.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('rentals', [
            'idRental' => $rental->idRental,
            'keputusanPengajuan' => 'Ditolak',
            'alasanPenolakan' => 'Jadwal bentrok dengan jadwal servis berkala kamera.',
        ]);

        // Stock must be automatically released back to 1!
        $this->assertEquals(1, $this->equipment->getAvailableStock($startDate, $endDate));
    }
}

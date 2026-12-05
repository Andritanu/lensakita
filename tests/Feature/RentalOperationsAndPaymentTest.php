<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Equipment;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalDetail;
use App\Models\ReturnRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RentalOperationsAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $pelanggan;
    protected Customer $customer;
    protected Equipment $equipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'namaPengguna' => 'admin_ops',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Admin',
        ]);

        $this->pelanggan = User::create([
            'namaPengguna' => 'LK-OPS01',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Pelanggan',
        ]);

        $this->customer = Customer::create([
            'user_id' => $this->pelanggan->idUser,
            'nama' => 'Penyewa Operasional',
            'nik' => '3201000000001234',
        ]);

        $category = Category::create(['namaKategori' => 'Kamera']);
        $this->equipment = Equipment::create([
            'category_id' => $category->idCategory,
            'nama' => 'Sony A7 IV',
            'hargaSewa' => 300000,
            'stok' => 5,
            'tampilDiKatalog' => true,
        ]);
    }

    public function test_admin_can_handover_equipment_physically(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 900000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/handover");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('Disewa', $rental->fresh()->statusPenyewaan);
    }

    public function test_admin_records_return_with_condition_and_calculates_delay(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 900000,
            'statusPenyewaan' => 'Disewa',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        // Customer returns on 2026-11-24 (2 days late) with damaged condition
        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/return", [
            'tanggalKembaliAktual' => '2026-11-24',
            'kondisiAlat' => 'Rusak',
            'keteranganKondisi' => 'Kaca filter UV pecah',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Dikembalikan', $rental->fresh()->statusPenyewaan);

        $returnRecord = ReturnRecord::where('rental_id', $rental->idRental)->firstOrFail();
        $this->assertEquals('Rusak', $returnRecord->kondisiAlat);
        $this->assertTrue((bool)$returnRecord->terlambat);
        $this->assertEquals(2, $returnRecord->selisihHariTerlambat);
        $this->assertEquals('Kaca filter UV pecah', $returnRecord->keteranganKondisi);
    }

    public function test_admin_can_record_return_with_direct_fine_on_late_submission(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 500000,
            'statusPenyewaan' => 'Disewa',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        Payment::create([
            'rental_id' => $rental->idRental,
            'metode' => 'Tunai',
            'jumlahDibayar' => 500000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
            'terverifikasi' => true,
        ]);

        // Submit return 3 days late with inline fine of 75,000
        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/return", [
            'tanggalKembaliAktual' => '2026-11-25',
            'kondisiAlat' => 'Baik',
            'jumlahDenda' => 75000,
            'alasanDenda' => 'Terlambat 3 hari',
        ]);

        $response->assertRedirect();
        $this->assertEquals('Dikembalikan', $rental->fresh()->statusPenyewaan);
        $this->assertEquals(575000, (float)$rental->fresh()->totalBiaya);

        // Previous rental payment remains Lunas, but order status reverts to Belum Lunas with remaining fine of 75,000
        $payment = Payment::where('rental_id', $rental->idRental)->first();
        $this->assertEquals('Lunas', $payment->statusPembayaran);
        $this->assertTrue((bool)$payment->terverifikasi);
        $this->assertFalse($rental->fresh()->isPaymentLunas());
        $remaining = (float)$rental->fresh()->totalBiaya - (float)$payment->jumlahDibayar;
        $this->assertEquals(75000, $remaining);
    }

    public function test_admin_can_input_manual_fine_reverting_order_status_to_belumbayar(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 900000,
            'statusPenyewaan' => 'Dikembalikan',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        $returnRecord = ReturnRecord::create([
            'rental_id' => $rental->idRental,
            'tanggalKembaliAktual' => '2026-11-23',
            'kondisiAlat' => 'Baik',
            'terlambat' => true,
            'selisihHariTerlambat' => 1,
        ]);

        // Prior to fine, payment was recorded as Lunas
        $payment = Payment::create([
            'rental_id' => $rental->idRental,
            'metode' => 'Tunai',
            'jumlahDibayar' => 900000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
            'terverifikasi' => true,
        ]);

        $this->assertTrue($rental->isPaymentLunas());

        // Admin adds manual fine for late return
        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/fines", [
            'jenisDenda' => 'Keterlambatan',
            'jumlahDenda' => 100000,
            'alasan' => 'Terlambat 1 hari',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Total biaya should increase by 100,000 to 1,000,000
        $this->assertEquals(1000000, (int)$rental->fresh()->totalBiaya);

        // PRD Rule: Order payment status reverts to 'BelumBayar' / not lunas, but previous payment remains credited
        $this->assertEquals('Lunas', $payment->fresh()->statusPembayaran);
        $this->assertTrue((bool)$payment->fresh()->terverifikasi);
        $this->assertFalse($rental->fresh()->isPaymentLunas());
        $remaining = (float)$rental->fresh()->totalBiaya - (float)$payment->fresh()->jumlahDibayar;
        $this->assertEquals(100000, $remaining);
    }

    public function test_admin_manual_payment_recording_and_qris_verification(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 900000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        // 1. Record QRIS payment without manual verification
        $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/payments", [
            'metode' => 'QRIS',
            'jumlahDibayar' => 900000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'BelumBayar',
        ]);

        $payment = Payment::where('rental_id', $rental->idRental)->firstOrFail();
        $this->assertEquals('BelumBayar', $payment->statusPembayaran);
        $this->assertFalse((bool)$payment->terverifikasi);

        // 2. Admin performs manual verification on QRIS
        $response = $this->actingAs($this->admin)->post("/admin/payments/{$payment->idPayment}/verify");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('Lunas', $payment->fresh()->statusPembayaran);
        $this->assertTrue((bool)$payment->fresh()->terverifikasi);
    }

    public function test_rental_cannot_be_completed_if_not_returned_or_not_lunas(): void
    {
        // Case A: Disewa and not returned
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 900000,
            'statusPenyewaan' => 'Disewa',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        Payment::create([
            'rental_id' => $rental->idRental,
            'metode' => 'Tunai',
            'jumlahDibayar' => 900000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
            'terverifikasi' => true,
        ]);

        // Attempt complete: should fail because not yet 'Dikembalikan'
        $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/complete")
            ->assertSessionHas('error');
        $this->assertEquals('Disewa', $rental->fresh()->statusPenyewaan);

        // Case B: Dikembalikan but payment is BelumBayar
        $rental->update(['statusPenyewaan' => 'Dikembalikan']);
        Payment::where('rental_id', $rental->idRental)->update(['statusPembayaran' => 'BelumBayar', 'terverifikasi' => false]);

        // Attempt complete: should fail because payment not Lunas
        $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/complete")
            ->assertSessionHas('error');
        $this->assertEquals('Dikembalikan', $rental->fresh()->statusPenyewaan);
    }

    public function test_rental_completes_when_returned_and_payment_lunas(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 900000,
            'statusPenyewaan' => 'Dikembalikan',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        Payment::create([
            'rental_id' => $rental->idRental,
            'metode' => 'Tunai',
            'jumlahDibayar' => 900000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
            'terverifikasi' => true,
        ]);

        $this->assertTrue($rental->canBeCompleted());

        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/complete");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('Selesai', $rental->fresh()->statusPenyewaan);

        // When rental is Selesai & Ditutup, denda panel and manual fine input must be hidden
        $showResponse = $this->actingAs($this->admin)->get("/admin/rentals/{$rental->idRental}");
        $showResponse->assertOk();
        $showResponse->assertSee('Transaksi Selesai & Ditutup', false);
        $showResponse->assertDontSee('Input Denda Manual');
        $showResponse->assertDontSee('Denda Keterlambatan & Kerusakan');
    }

    public function test_admin_cannot_record_payment_exceeding_remaining_bill_or_when_already_paid(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 500000,
            'statusPenyewaan' => 'Disewa',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        // Attempt to pay more than totalBiaya (e.g. 600,000)
        $response = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/payments", [
            'metode' => 'Tunai',
            'jumlahDibayar' => 600000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
        ]);
        $response->assertSessionHasErrors(['jumlahDibayar']);

        // Record exact payment of 500,000
        $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/payments", [
            'metode' => 'Tunai',
            'jumlahDibayar' => 500000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
        ]);

        // Attempt second payment when already fully paid
        $response2 = $this->actingAs($this->admin)->post("/admin/rentals/{$rental->idRental}/payments", [
            'metode' => 'Tunai',
            'jumlahDibayar' => 100000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
        ]);
        $response2->assertSessionHas('error');
    }

    public function test_admin_can_delete_accidental_payment(): void
    {
        $rental = Rental::create([
            'customer_id' => $this->customer->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 500000,
            'statusPenyewaan' => 'Disewa',
            'keputusanPengajuan' => 'Disetujui',
        ]);

        $payment = Payment::create([
            'rental_id' => $rental->idRental,
            'metode' => 'Tunai',
            'jumlahDibayar' => 500000,
            'tanggalPembayaran' => '2026-11-20',
            'statusPembayaran' => 'Lunas',
            'terverifikasi' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/payments/{$payment->idPayment}");
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('payments', [
            'idPayment' => $payment->idPayment,
        ]);
    }
}


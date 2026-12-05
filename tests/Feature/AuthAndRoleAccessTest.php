<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Kode Akses Pelanggan');
        $response->assertSee('Admin / Owner');
    }

    public function test_pelanggan_can_login_using_access_code(): void
    {
        $kodeAkses = 'LK-TEST01';
        $user = User::create([
            'namaPengguna' => $kodeAkses,
            'kredensialHash' => Hash::make($kodeAkses),
            'role' => 'Pelanggan',
        ]);
        Customer::create([
            'user_id' => $user->idUser,
            'nama' => 'Penyewa Uji',
            'nik' => '3201000000000001',
        ]);

        $response = $this->post('/login', [
            'login_type' => 'pelanggan',
            'kodeAkses' => $kodeAkses,
        ]);

        $response->assertRedirect(route('katalog.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pelanggan_cannot_login_with_invalid_access_code(): void
    {
        $response = $this->from('/login')->post('/login', [
            'login_type' => 'pelanggan',
            'kodeAkses' => 'LK-SALAH99',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('kodeAkses');
        $this->assertGuest();
    }

    public function test_admin_can_login_with_username_and_password(): void
    {
        $admin = User::create([
            'namaPengguna' => 'admin_test',
            'kredensialHash' => Hash::make('secretAdmin123'),
            'role' => 'Admin',
        ]);

        $response = $this->post('/login', [
            'login_type' => 'admin_owner',
            'namaPengguna' => 'admin_test',
            'password' => 'secretAdmin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_owner_can_login_with_username_and_password(): void
    {
        $owner = User::create([
            'namaPengguna' => 'owner_test',
            'kredensialHash' => Hash::make('secretOwner123'),
            'role' => 'Owner',
        ]);

        $response = $this->post('/login', [
            'login_type' => 'admin_owner',
            'namaPengguna' => 'owner_test',
            'password' => 'secretOwner123',
        ]);

        $response->assertRedirect(route('owner.dashboard'));
        $this->assertAuthenticatedAs($owner);
    }

    public function test_admin_cannot_access_owner_dashboard(): void
    {
        $admin = User::create([
            'namaPengguna' => 'admin_guard',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->get('/owner/dashboard');
        $response->assertStatus(403);
    }

    public function test_owner_cannot_access_admin_dashboard(): void
    {
        $owner = User::create([
            'namaPengguna' => 'owner_guard',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Owner',
        ]);

        $response = $this->actingAs($owner)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_pelanggan_cannot_access_admin_or_owner_dashboard(): void
    {
        $user = User::create([
            'namaPengguna' => 'LK-GUARD',
            'kredensialHash' => Hash::make('LK-GUARD'),
            'role' => 'Pelanggan',
        ]);

        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($user)->get('/owner/dashboard')->assertStatus(403);
    }

    public function test_owner_cannot_perform_mutating_actions(): void
    {
        $owner = User::create([
            'namaPengguna' => 'owner_mutasi',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Owner',
        ]);

        // Attempt to create customer as Owner
        $response = $this->actingAs($owner)->post('/admin/customers', [
            'nama' => 'Ilegal Customer',
            'nik' => '3201111122223333',
        ]);

        $response->assertStatus(403);
    }

    public function test_pelanggan_can_only_view_their_own_rental(): void
    {
        // Customer 1
        $user1 = User::create([
            'namaPengguna' => 'LK-CUST01',
            'kredensialHash' => Hash::make('LK-CUST01'),
            'role' => 'Pelanggan',
        ]);
        $cust1 = Customer::create([
            'user_id' => $user1->idUser,
            'nama' => 'Cust 1',
            'nik' => '1111222233334444',
        ]);
        $rental1 = Rental::create([
            'customer_id' => $cust1->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 200000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Menunggu',
        ]);

        // Customer 2
        $user2 = User::create([
            'namaPengguna' => 'LK-CUST02',
            'kredensialHash' => Hash::make('LK-CUST02'),
            'role' => 'Pelanggan',
        ]);
        $cust2 = Customer::create([
            'user_id' => $user2->idUser,
            'nama' => 'Cust 2',
            'nik' => '5555666677778888',
        ]);
        $rental2 = Rental::create([
            'customer_id' => $cust2->idCustomer,
            'tanggalMulai' => '2026-11-20',
            'tanggalSelesai' => '2026-11-22',
            'totalBiaya' => 300000,
            'statusPenyewaan' => 'Dipesan',
            'keputusanPengajuan' => 'Menunggu',
        ]);

        // User 1 accesses their own rental (200 OK)
        $this->actingAs($user1)->get("/pelanggan/rentals/{$rental1->idRental}")->assertStatus(200);

        // User 1 attempts to access User 2's rental (403 Forbidden)
        $this->actingAs($user1)->get("/pelanggan/rentals/{$rental2->idRental}")->assertStatus(403);
    }

    public function test_admin_can_create_customer_and_generate_access_code(): void
    {
        $admin = User::create([
            'namaPengguna' => 'admin_gen',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->post('/admin/customers', [
            'nama' => 'Siti Aminah',
            'nik' => '3201999988887777',
            'custom_kode' => 'LK-SITI01',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('generated_code', 'LK-SITI01');

        $this->assertDatabaseHas('users', [
            'namaPengguna' => 'LK-SITI01',
            'role' => 'Pelanggan',
        ]);

        $this->assertDatabaseHas('customers', [
            'nama' => 'Siti Aminah',
            'nik' => '3201999988887777',
        ]);
    }

    public function test_user_can_logout(): void
    {
        $admin = User::create([
            'namaPengguna' => 'admin_logout',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Admin',
        ]);

        $response = $this->actingAs($admin)->post('/logout');
        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_guest_can_view_registration_page(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Pelanggan');
        $response->assertSee('Nama Lengkap Sesuai KTP');
        $response->assertSee('Nomor Induk Kependudukan (NIK)');
    }

    public function test_customer_can_register_themselves_publicly(): void
    {
        $response = $this->post('/register', [
            'nama' => 'Ahmad Fauzi',
            'nik' => '3201888877776666',
            'custom_kode' => 'LK-FAUZI',
        ]);

        $response->assertRedirect(route('katalog.index'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'namaPengguna' => 'LK-FAUZI',
            'role' => 'Pelanggan',
        ]);

        $this->assertDatabaseHas('customers', [
            'nama' => 'Ahmad Fauzi',
            'nik' => '3201888877776666',
        ]);
    }

    public function test_customer_registration_validates_nik_uniqueness(): void
    {
        $user = User::create([
            'namaPengguna' => 'LK-EXISTING',
            'kredensialHash' => Hash::make('LK-EXISTING'),
            'role' => 'Pelanggan',
        ]);
        Customer::create([
            'user_id' => $user->idUser,
            'nama' => 'Existing Customer',
            'nik' => '3201111122223333',
        ]);

        $response = $this->from('/register')->post('/register', [
            'nama' => 'Duplicate Person',
            'nik' => '3201111122223333',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('nik');
        $this->assertGuest();
    }
}

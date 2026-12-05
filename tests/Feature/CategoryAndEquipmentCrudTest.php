<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryAndEquipmentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $pelanggan;
    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'namaPengguna' => 'admin_crud',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Admin',
        ]);

        $this->pelanggan = User::create([
            'namaPengguna' => 'LK-USER01',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Pelanggan',
        ]);

        $this->owner = User::create([
            'namaPengguna' => 'owner_crud',
            'kredensialHash' => Hash::make('secret'),
            'role' => 'Owner',
        ]);
    }

    public function test_admin_can_view_category_list(): void
    {
        Category::create(['namaKategori' => 'Kamera DSLR']);

        $response = $this->actingAs($this->admin)->get('/admin/categories');
        $response->assertStatus(200);
        $response->assertSee('Kamera DSLR');
    }

    public function test_admin_can_create_category(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/categories', [
            'namaKategori' => 'Lighting & Flash',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['namaKategori' => 'Lighting & Flash']);
    }

    public function test_admin_can_update_category(): void
    {
        $category = Category::create(['namaKategori' => 'Lensa Prime']);

        $response = $this->actingAs($this->admin)->put("/admin/categories/{$category->idCategory}", [
            'namaKategori' => 'Lensa Fixed Prime',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['namaKategori' => 'Lensa Fixed Prime']);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $category = Category::create(['namaKategori' => 'Drone']);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$category->idCategory}");
        $response->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['namaKategori' => 'Drone']);
    }

    public function test_admin_cannot_delete_category_with_equipment(): void
    {
        $category = Category::create(['namaKategori' => 'Kamera']);
        Equipment::create([
            'category_id' => $category->idCategory,
            'nama' => 'Sony A7S III',
            'hargaSewa' => 400000,
            'stok' => 2,
            'tampilDiKatalog' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/categories/{$category->idCategory}");
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['namaKategori' => 'Kamera']);
    }

    public function test_pelanggan_cannot_create_or_modify_categories(): void
    {
        $this->actingAs($this->pelanggan)->post('/admin/categories', [
            'namaKategori' => 'Hacked Category',
        ])->assertStatus(403);
    }

    public function test_owner_cannot_modify_categories(): void
    {
        $category = Category::create(['namaKategori' => 'Tripod']);

        $this->actingAs($this->owner)->delete("/admin/categories/{$category->idCategory}")
            ->assertStatus(403);
    }

    public function test_admin_can_create_equipment(): void
    {
        $category = Category::create(['namaKategori' => 'Lensa']);

        $response = $this->actingAs($this->admin)->post('/admin/equipments', [
            'category_id' => $category->idCategory,
            'nama' => 'Canon EF 70-200mm f/2.8L IS III',
            'deskripsi' => 'Lensa telephoto profesional',
            'hargaSewa' => 250000,
            'stok' => 3,
            'tampilDiKatalog' => 1,
        ]);

        $response->assertRedirect(route('admin.equipments.index'));
        $this->assertDatabaseHas('equipments', [
            'nama' => 'Canon EF 70-200mm f/2.8L IS III',
            'stok' => 3,
        ]);
    }

    public function test_admin_can_update_equipment(): void
    {
        $category = Category::create(['namaKategori' => 'Gimbal']);
        $equipment = Equipment::create([
            'category_id' => $category->idCategory,
            'nama' => 'DJI Ronin SC',
            'hargaSewa' => 100000,
            'stok' => 2,
            'tampilDiKatalog' => true,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/equipments/{$equipment->idEquipment}", [
            'category_id' => $category->idCategory,
            'nama' => 'DJI Ronin SC 2 Pro Combo',
            'deskripsi' => 'Gimbal stabilizer dengan focus wheel',
            'hargaSewa' => 150000,
            'stok' => 4,
            'tampilDiKatalog' => 1,
        ]);

        $response->assertRedirect(route('admin.equipments.index'));
        $this->assertDatabaseHas('equipments', [
            'idEquipment' => $equipment->idEquipment,
            'nama' => 'DJI Ronin SC 2 Pro Combo',
            'hargaSewa' => 150000,
            'stok' => 4,
        ]);
    }

    public function test_admin_can_delete_equipment(): void
    {
        $category = Category::create(['namaKategori' => 'Audio']);
        $equipment = Equipment::create([
            'category_id' => $category->idCategory,
            'nama' => 'Rode Wireless GO II',
            'hargaSewa' => 80000,
            'stok' => 2,
            'tampilDiKatalog' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/equipments/{$equipment->idEquipment}");
        $response->assertRedirect(route('admin.equipments.index'));
        $this->assertDatabaseMissing('equipments', ['idEquipment' => $equipment->idEquipment]);
    }

    public function test_admin_can_create_equipment_with_image_and_see_in_catalog(): void
    {
        Storage::fake('public');
        $category = Category::create(['namaKategori' => 'Kamera Mirrorless']);

        $file = UploadedFile::fake()->image('sony_a7.jpg', 600, 400);

        $response = $this->actingAs($this->admin)->post('/admin/equipments', [
            'category_id' => $category->idCategory,
            'nama' => 'Sony Alpha A7S III',
            'deskripsi' => 'Kamera video 4K 120fps terbaik',
            'hargaSewa' => 350000,
            'stok' => 2,
            'tampilDiKatalog' => 1,
            'gambar' => $file,
        ]);

        $response->assertRedirect(route('admin.equipments.index'));
        $equipment = Equipment::where('nama', 'Sony Alpha A7S III')->firstOrFail();
        $this->assertNotNull($equipment->gambar);
        Storage::disk('public')->assertExists($equipment->gambar);

        // Catalog view should display the uploaded image
        $catalogResponse = $this->actingAs($this->pelanggan)->get('/katalog');
        $catalogResponse->assertOk();
        $catalogResponse->assertSee($equipment->imageUrl);
    }
}


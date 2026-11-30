<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataPhase2Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Helper to get seeded Admin user.
     */
    protected function getAdmin(): User
    {
        return User::where('role', 'admin')->first();
    }

    /**
     * Helper to get seeded Staff user.
     */
    protected function getStaff(): User
    {
        return User::where('role', 'staff')->first();
    }

    // ==========================================
    // 1. CATEGORY TESTS
    // ==========================================

    public function test_admin_can_view_category_list(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/categories');
        $response->assertStatus(200);
        $response->assertSee('Kategori Alat Pendakian');
        $response->assertSee('Tenda');
    }

    public function test_staff_cannot_access_categories(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/categories');
        $response->assertStatus(403);
    }

    public function test_admin_can_create_category(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->post('/categories', [
            'name' => 'Climbing & Carabiner',
            'description' => 'Peralatan panjat tebing dan pengaman',
        ]);

        $response->assertRedirect('/categories');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', [
            'name' => 'Climbing & Carabiner',
        ]);
    }

    public function test_category_creation_requires_unique_name(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->post('/categories', [
            'name' => 'Tenda', // sudah ada di seeder
            'description' => 'Kategori duplikat',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->getAdmin();
        $category = Category::where('name', 'Aksesori')->first();

        $response = $this->actingAs($admin)->put("/categories/{$category->id}", [
            'name' => 'Aksesori & Perlengkapan Tambahan',
            'description' => 'Diperbarui untuk pengujian',
        ]);

        $response->assertRedirect('/categories');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Aksesori & Perlengkapan Tambahan',
        ]);
    }

    public function test_cannot_delete_category_with_items(): void
    {
        $admin = $this->getAdmin();
        $categoryWithItems = Category::has('items')->first();

        $response = $this->actingAs($admin)->delete("/categories/{$categoryWithItems->id}");

        $response->assertRedirect('/categories');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', [
            'id' => $categoryWithItems->id,
        ]);
    }

    public function test_can_delete_empty_category(): void
    {
        $admin = $this->getAdmin();
        $emptyCategory = Category::create([
            'name' => 'Kategori Kosong Dummy',
            'description' => 'Kategori tanpa item',
        ]);

        $response = $this->actingAs($admin)->delete("/categories/{$emptyCategory->id}");

        $response->assertRedirect('/categories');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', [
            'id' => $emptyCategory->id,
        ]);
    }

    // ==========================================
    // 2. ITEM TESTS
    // ==========================================

    public function test_admin_and_staff_can_view_items_directory(): void
    {
        $admin = $this->getAdmin();
        $staff = $this->getStaff();

        $adminRes = $this->actingAs($admin)->get('/items');
        $adminRes->assertStatus(200);
        $adminRes->assertSee('Inventaris Alat Pendakian');

        $staffRes = $this->actingAs($staff)->get('/items');
        $staffRes->assertStatus(200);
        $staffRes->assertSee('Inventaris Alat Pendakian');
    }

    public function test_admin_can_create_new_item_with_photo_and_initial_stock(): void
    {
        Storage::fake('public');
        $admin = $this->getAdmin();
        $category = Category::first();
        $photo = UploadedFile::fake()->image('tenda-arpenaz.jpg', 600, 600);

        $response = $this->actingAs($admin)->post('/items', [
            'category_id' => $category->id,
            'code' => 'TND-TEST-99',
            'name' => 'Tenda Dome Arpenaz Test',
            'description' => 'Tenda tes unit',
            'photo' => $photo,
            'daily_price' => 45000,
            'total_stock' => 5,
            'replacement_value' => 500000,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/items');
        $response->assertSessionHas('success');

        $item = Item::where('code', 'TND-TEST-99')->first();
        $this->assertNotNull($item);
        $this->assertEquals(5, $item->total_stock);
        $this->assertEquals(45000, (int) $item->daily_price);

        // Verifikasi file tersimpan di storage
        Storage::disk('public')->assertExists($item->photo);

        // Verifikasi pencatatan otomatis ke stock adjustments
        $this->assertDatabaseHas('stock_adjustments', [
            'item_id' => $item->id,
            'type' => 'tambah',
            'quantity' => 5,
        ]);
    }

    public function test_staff_cannot_create_item(): void
    {
        $staff = $this->getStaff();
        $category = Category::first();

        $response = $this->actingAs($staff)->post('/items', [
            'category_id' => $category->id,
            'code' => 'ILLEGAL-01',
            'name' => 'Alat Ilegal',
            'daily_price' => 10000,
            'total_stock' => 1,
            'replacement_value' => 100000,
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_view_item_details(): void
    {
        $admin = $this->getAdmin();
        $item = Item::first();

        $response = $this->actingAs($admin)->get("/items/{$item->id}");
        $response->assertStatus(200);
        $response->assertSee($item->name);
        $response->assertSee($item->code);
    }

    public function test_admin_can_update_item(): void
    {
        $admin = $this->getAdmin();
        $item = Item::first();

        $response = $this->actingAs($admin)->put("/items/{$item->id}", [
            'category_id' => $item->category_id,
            'code' => $item->code,
            'name' => $item->name.' (Edisi Diperbarui)',
            'description' => 'Keterangan baru hasil tes',
            'daily_price' => 55000,
            'replacement_value' => 750000,
            'is_active' => '1',
        ]);

        $response->assertRedirect("/items/{$item->id}");
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'daily_price' => 55000,
        ]);
    }

    public function test_cannot_delete_item_with_active_rental(): void
    {
        $admin = $this->getAdmin();
        // Cari item yang memiliki transaksi rental aktif (dipinjam / dikonfirmasi)
        $activeItem = Item::whereHas('rentalItems.rental', function ($q) {
            $q->whereIn('status', ['dipinjam', 'dikonfirmasi']);
        })->first();

        if ($activeItem) {
            $response = $this->actingAs($admin)->delete("/items/{$activeItem->id}");
            $response->assertRedirect('/items');
            $response->assertSessionHas('error');
            $this->assertDatabaseHas('items', ['id' => $activeItem->id]);
        }
    }

    // ==========================================
    // 3. STOCK ADJUSTMENT TESTS
    // ==========================================

    public function test_admin_can_view_stock_adjustment_page(): void
    {
        $admin = $this->getAdmin();
        $item = Item::first();

        $response = $this->actingAs($admin)->get("/items/{$item->id}/stock");
        $response->assertStatus(200);
        $response->assertSee('Penyesuaian Stok:');
    }

    public function test_staff_cannot_access_stock_adjustment_page(): void
    {
        $staff = $this->getStaff();
        $item = Item::first();

        $response = $this->actingAs($staff)->get("/items/{$item->id}/stock");
        $response->assertStatus(403);
    }

    public function test_stock_adjustment_tambah_increases_total_stock(): void
    {
        $admin = $this->getAdmin();
        $item = Item::first();
        $initialTotal = $item->total_stock;

        $response = $this->actingAs($admin)->post("/items/{$item->id}/stock", [
            'type' => 'tambah',
            'quantity' => 3,
            'note' => 'Penambahan unit tes pengadaan',
        ]);

        $response->assertRedirect("/items/{$item->id}/stock");
        $response->assertSessionHas('success');

        $item->refresh();
        $this->assertEquals($initialTotal + 3, $item->total_stock);
        $this->assertDatabaseHas('stock_adjustments', [
            'item_id' => $item->id,
            'type' => 'tambah',
            'quantity' => 3,
            'note' => 'Penambahan unit tes pengadaan',
        ]);
    }

    public function test_stock_adjustment_kurang_rejects_excess_reduction(): void
    {
        $admin = $this->getAdmin();
        $item = Item::first();

        // Pengurangan melebihi seluruh total stok fisik
        $excessQty = $item->total_stock + 10;

        $response = $this->actingAs($admin)->post("/items/{$item->id}/stock", [
            'type' => 'kurang',
            'quantity' => $excessQty,
            'note' => 'Pengurangan berlebih',
        ]);

        $response->assertSessionHasErrors('quantity');
    }

    public function test_stock_adjustment_afkir_and_perbaikan_selesai(): void
    {
        $admin = $this->getAdmin();
        // Buat item uji dengan stok rusak
        $testItem = Item::create([
            'category_id' => Category::first()->id,
            'code' => 'AFK-TEST-01',
            'name' => 'Item Uji Servis',
            'daily_price' => 20000,
            'total_stock' => 10,
            'damaged_stock' => 4,
            'replacement_value' => 200000,
            'is_active' => true,
        ]);

        // 1. Selesai perbaikan 2 unit
        $resRepair = $this->actingAs($admin)->post("/items/{$testItem->id}/stock", [
            'type' => 'perbaikan_selesai',
            'quantity' => 2,
            'note' => '2 unit selesai dijahit/diservis',
        ]);

        $resRepair->assertRedirect("/items/{$testItem->id}/stock");
        $testItem->refresh();
        $this->assertEquals(2, $testItem->damaged_stock); // 4 - 2 = 2
        $this->assertEquals(10, $testItem->total_stock);

        // 2. Afkir 1 unit dari 2 unit rusak tersisa
        $resAfkir = $this->actingAs($admin)->post("/items/{$testItem->id}/stock", [
            'type' => 'afkir',
            'quantity' => 1,
            'note' => '1 unit sobek parah di-afkir',
        ]);

        $resAfkir->assertRedirect("/items/{$testItem->id}/stock");
        $testItem->refresh();
        $this->assertEquals(1, $testItem->damaged_stock); // 2 - 1 = 1
        $this->assertEquals(9, $testItem->total_stock);   // 10 - 1 = 9
    }

    // ==========================================
    // 4. CUSTOMER TESTS
    // ==========================================

    public function test_staff_can_view_and_create_customers(): void
    {
        $staff = $this->getStaff();

        $listRes = $this->actingAs($staff)->get('/customers');
        $listRes->assertStatus(200);

        $createRes = $this->actingAs($staff)->post('/customers', [
            'name' => 'Pendaki Budi Prakoso',
            'identity_number' => '3501234567890001',
            'phone' => '081234567899',
            'address' => 'Malang, Jawa Timur',
            'notes' => 'Pernah mendaki Semeru',
        ]);

        $createRes->assertSessionHas('success');
        $this->assertDatabaseHas('customers', [
            'name' => 'Pendaki Budi Prakoso',
            'identity_number' => '3501234567890001',
        ]);
    }

    public function test_staff_cannot_delete_customer(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();

        $response = $this->actingAs($staff)->delete("/customers/{$customer->id}");
        $response->assertStatus(403);
    }

    public function test_admin_cannot_delete_customer_with_rentals(): void
    {
        $admin = $this->getAdmin();
        $customerWithRentals = Customer::has('rentals')->first();

        $response = $this->actingAs($admin)->delete("/customers/{$customerWithRentals->id}");

        $response->assertRedirect('/customers');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('customers', [
            'id' => $customerWithRentals->id,
        ]);
    }

    public function test_admin_can_delete_customer_without_rentals(): void
    {
        $admin = $this->getAdmin();
        $newCustomer = Customer::create([
            'name' => 'Pelanggan Baru Tanpa Sewa',
            'identity_number' => '9999999999999999',
            'phone' => '089999999999',
        ]);

        $response = $this->actingAs($admin)->delete("/customers/{$newCustomer->id}");

        $response->assertRedirect('/customers');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('customers', [
            'id' => $newCustomer->id,
        ]);
    }

    // ==========================================
    // 5. ROLE AUTHORIZATION MATRIX (BAGIAN 8)
    // ==========================================

    public function test_guest_redirected_to_login_for_all_master_data_routes(): void
    {
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
        $this->get('/items/create')->assertRedirect('/login');
        $this->get('/customers')->assertRedirect('/login');
        $this->get('/customers/create')->assertRedirect('/login');
    }

    public function test_staff_cannot_perform_admin_only_operations_according_to_section_8(): void
    {
        $staff = $this->getStaff();
        $item = Item::first();
        $category = Category::first();

        // 1. Staff cannot view create item page
        $this->actingAs($staff)->get('/items/create')->assertStatus(403);

        // 2. Staff cannot view edit item page
        $this->actingAs($staff)->get("/items/{$item->id}/edit")->assertStatus(403);

        // 3. Staff cannot update item
        $this->actingAs($staff)->put("/items/{$item->id}", [
            'name' => 'Perubahan Ilegal',
        ])->assertStatus(403);

        // 4. Staff cannot delete item
        $this->actingAs($staff)->delete("/items/{$item->id}")->assertStatus(403);

        // 5. Staff cannot view or submit stock adjustments
        $this->actingAs($staff)->get("/items/{$item->id}/stock")->assertStatus(403);
        $this->actingAs($staff)->post("/items/{$item->id}/stock", [
            'type' => 'tambah',
            'quantity' => 1,
        ])->assertStatus(403);

        // 6. Staff cannot create, edit, or delete categories
        $this->actingAs($staff)->post('/categories', ['name' => 'Kategori Baru'])->assertStatus(403);
        $this->actingAs($staff)->get("/categories/{$category->id}/edit")->assertStatus(403);
        $this->actingAs($staff)->put("/categories/{$category->id}", ['name' => 'Update'])->assertStatus(403);
        $this->actingAs($staff)->delete("/categories/{$category->id}")->assertStatus(403);
    }

    public function test_staff_has_view_access_to_items_and_customers_crud_except_delete(): void
    {
        $staff = $this->getStaff();
        $item = Item::first();
        $customer = Customer::first();

        // Staff can view items catalog and detail
        $this->actingAs($staff)->get('/items')->assertStatus(200);
        $this->actingAs($staff)->get("/items/{$item->id}")->assertStatus(200);

        // Staff can view customers directory, detail, create, and edit
        $this->actingAs($staff)->get('/customers')->assertStatus(200);
        $this->actingAs($staff)->get("/customers/{$customer->id}")->assertStatus(200);
        $this->actingAs($staff)->get('/customers/create')->assertStatus(200);
        $this->actingAs($staff)->get("/customers/{$customer->id}/edit")->assertStatus(200);

        // Staff can update customer
        $res = $this->actingAs($staff)->put("/customers/{$customer->id}", [
            'name' => $customer->name,
            'identity_number' => $customer->identity_number,
            'phone' => '08111222333',
            'address' => 'Surabaya',
        ]);
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'phone' => '08111222333',
        ]);
    }

    // ==========================================
    // 6. INDONESIAN SERVER VALIDATION MESSAGES
    // ==========================================

    public function test_category_validation_messages_are_in_indonesian(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->post('/categories', []);
        $response->assertSessionHasErrors([
            'name' => 'Nama kategori wajib diisi.',
        ]);
    }

    public function test_item_validation_messages_are_in_indonesian(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->post('/items', []);
        $response->assertSessionHasErrors([
            'category_id' => 'Kategori alat wajib dipilih.',
            'code' => 'Kode alat wajib diisi.',
            'name' => 'Nama alat wajib diisi.',
            'daily_price' => 'Harga sewa per hari wajib diisi.',
            'total_stock' => 'Jumlah stok awal wajib diisi.',
            'replacement_value' => 'Nilai ganti rugi/denda wajib diisi.',
        ]);
    }

    public function test_stock_adjustment_validation_messages_are_in_indonesian(): void
    {
        $admin = $this->getAdmin();
        $item = Item::first();

        $response = $this->actingAs($admin)->post("/items/{$item->id}/stock", [
            'type' => 'jenis_tidak_valid',
            'quantity' => 0,
        ]);

        $response->assertSessionHasErrors([
            'type' => 'Pilihan jenis penyesuaian stok tidak valid.',
            'quantity' => 'Jumlah penyesuaian minimal 1 unit.',
        ]);
    }

    public function test_customer_validation_messages_are_in_indonesian(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->post('/customers', []);
        $response->assertSessionHasErrors([
            'name' => 'Nama lengkap pelanggan wajib diisi.',
            'identity_number' => 'Nomor KTP / identitas wajib diisi.',
            'phone' => 'Nomor WhatsApp / telepon wajib diisi.',
        ]);
    }

    // ==========================================
    // 7. SEARCH, FILTER, AND PAGINATION
    // ==========================================

    public function test_items_search_and_filter_functionality(): void
    {
        $admin = $this->getAdmin();
        $tenda = Item::where('name', 'like', '%Tenda%')->first();

        // Search by keyword
        $searchRes = $this->actingAs($admin)->get('/items?search='.urlencode($tenda->name));
        $searchRes->assertStatus(200);
        $searchRes->assertSee($tenda->name);

        // Filter by category
        $filterRes = $this->actingAs($admin)->get('/items?category_id='.$tenda->category_id);
        $filterRes->assertStatus(200);
        $filterRes->assertSee($tenda->name);

        // Filter by status
        $statusRes = $this->actingAs($admin)->get('/items?status=active');
        $statusRes->assertStatus(200);
    }

    public function test_customers_search_functionality(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();

        // Search by phone
        $resPhone = $this->actingAs($staff)->get('/customers?search='.$customer->phone);
        $resPhone->assertStatus(200);
        $resPhone->assertSee($customer->name);

        // Search by NIK
        $resNik = $this->actingAs($staff)->get('/customers?search='.$customer->identity_number);
        $resNik->assertStatus(200);
        $resNik->assertSee($customer->name);
    }
}

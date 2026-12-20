<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesAndItemSizeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_rental_catalog_and_shop_catalog_are_separated_and_show_sizes(): void
    {
        // Katalog Sewa menampilkan Jaket beserta ukuran, TIDAK menampilkan item khusus dijual
        $jacketResponse = $this->get('/catalog?search=Jaket');
        $jacketResponse->assertStatus(200);
        $jacketResponse->assertSee('Jaket Gorpcore Waterproof');
        $jacketResponse->assertSee('Ukuran: M, L, XL');

        foreach (['Emergency Blanket', 'Hand Warmer', 'Baterai', 'Jas Hujan'] as $saleName) {
            $res = $this->get('/catalog?search='.urlencode($saleName));
            $res->assertStatus(200);
            $res->assertSee('Tidak ada alat yang cocok');
        }

        // Katalog Barang Dijual (/shop) hanya menampilkan 4 item beli putus + ukuran Jas Hujan
        $shopResponse = $this->get('/shop');
        $shopResponse->assertStatus(200);
        $shopResponse->assertSee('Jas Hujan Outdoor Waterproof');
        $shopResponse->assertSee('All Size (Fit to XL)');
        $shopResponse->assertSee('Hand Warmer Pad Penghangat Tubuh');
        $shopResponse->assertSee('Emergency Blanket Thermal');
        $shopResponse->assertSee('Baterai ABC Alkaline (1 Pasang)');
        $shopResponse->assertDontSee('Tenda K2 (Kapasitas 2 Orang)');
    }

    public function test_sale_item_cannot_be_rented_through_booking_portal(): void
    {
        $customerUser = User::factory()->create(['role' => 'customer']);
        $saleItem = Item::where('code', 'JSH-001')->firstOrFail();

        $response = $this->actingAs($customerUser)->post('/my/bookings', [
            'name' => 'Pendaki Uji',
            'identity_number' => '3507111204958888',
            'phone' => '081234567888',
            'address' => 'Jl. Pendakian No. 1',
            'start_date' => now()->addDays(3)->format('Y-m-d'),
            'end_date' => now()->addDays(5)->format('Y-m-d'),
            'items' => [
                ['item_id' => $saleItem->id, 'quantity' => 1],
            ],
            'payment_method' => 'tunai',
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_customer_can_purchase_sale_item_and_cancel_to_restore_stock(): void
    {
        $customerUser = User::factory()->create(['role' => 'customer']);
        Customer::create([
            'user_id' => $customerUser->id,
            'name' => 'Pembeli Uji',
            'identity_number' => '3507111204957777',
            'phone' => '081234567777',
        ]);

        $battery = Item::where('code', 'BAT-001')->firstOrFail();
        $initialStock = $battery->total_stock;

        $storeRes = $this->actingAs($customerUser)->post('/my/purchases', [
            'buyer_name' => 'Pembeli Uji',
            'buyer_phone' => '081234567777',
            'items' => [
                ['item_id' => $battery->id, 'quantity' => 3],
            ],
            'payment_method' => 'transfer',
            'notes' => 'Beli baterai AAA',
        ]);

        $sale = Sale::latest('id')->first();
        $this->assertNotNull($sale);
        $this->assertEquals('menunggu_konfirmasi', $sale->status);
        $this->assertEquals(15000, (int) $sale->total_amount);
        $storeRes->assertRedirect(route('my.purchases.show', $sale));

        // Stok berkurang 3 unit
        $this->assertEquals($initialStock - 3, $battery->fresh()->total_stock);

        // Batalkan pembelian -> stok kembali
        $cancelRes = $this->actingAs($customerUser)->post(route('my.purchases.cancel', $sale));
        $cancelRes->assertRedirect(route('my.purchases.show', $sale));
        $this->assertEquals('dibatalkan', $sale->fresh()->status);
        $this->assertEquals($initialStock, $battery->fresh()->total_stock);
    }

    public function test_staff_can_record_pos_sale_and_confirm_pending_sale(): void
    {
        $staff = User::where('role', 'staff')->firstOrFail();
        $handWarmer = Item::where('code', 'HWR-001')->firstOrFail();
        $initialStock = $handWarmer->total_stock;

        $response = $this->actingAs($staff)->post('/sales', [
            'buyer_name' => 'Walkin Pendaki',
            'buyer_phone' => '081299988877',
            'items' => [
                ['item_id' => $handWarmer->id, 'quantity' => 2],
            ],
            'payment_method' => 'tunai',
        ]);

        $sale = Sale::latest('id')->first();
        $this->assertNotNull($sale);
        $this->assertEquals('selesai', $sale->status);
        $this->assertEquals(26000, (int) $sale->total_amount);
        $response->assertRedirect(route('sales.show', $sale));
        $this->assertEquals($initialStock - 2, $handWarmer->fresh()->total_stock);
    }

    public function test_admin_can_create_item_with_type_and_size(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $category = Category::where('name', 'Pakaian')->firstOrFail();

        $response = $this->actingAs($admin)->post('/items', [
            'category_id' => $category->id,
            'type' => 'rent',
            'size' => 'L, XL, XXL',
            'code' => 'JKT-NEW-01',
            'name' => 'Jaket Gunung Summit Pro',
            'daily_price' => 30000,
            'total_stock' => 4,
            'replacement_value' => 600000,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/items');
        $this->assertDatabaseHas('items', [
            'code' => 'JKT-NEW-01',
            'type' => 'rent',
            'size' => 'L, XL, XXL',
        ]);
    }

    public function test_booking_and_purchase_save_and_display_selected_size(): void
    {
        $pants = Item::where('code', 'CLN-001')->firstOrFail();
        $shoes = Item::where('code', 'SPT-001')->firstOrFail();

        $this->assertSame(['M', 'L', 'XL'], $pants->available_sizes);
        $this->assertSame(['39', '40', '41', '42', '43'], $shoes->available_sizes);

        $customerUser = User::factory()->create(['role' => 'customer']);

        $bookingRes = $this->actingAs($customerUser)->post('/my/bookings', [
            'name' => 'Pendaki Ukuran',
            'identity_number' => '3507111204955555',
            'phone' => '081234565555',
            'address' => 'Jl. Gunung No. 5',
            'start_date' => now()->addDays(4)->format('Y-m-d'),
            'end_date' => now()->addDays(6)->format('Y-m-d'),
            'items' => [
                ['item_id' => $pants->id, 'selected_size' => 'XL', 'quantity' => 1],
            ],
            'payment_method' => 'tunai',
        ]);

        $rental = Rental::latest('id')->first();
        $bookingRes->assertRedirect(route('my.bookings.show', $rental));

        $this->assertDatabaseHas('rental_items', [
            'rental_id' => $rental->id,
            'item_id' => $pants->id,
            'selected_size' => 'XL',
        ]);

        $showRes = $this->actingAs($customerUser)->get(route('my.bookings.show', $rental));
        $showRes->assertStatus(200);
        $showRes->assertSee('Ukuran: XL');

        $receiptRes = $this->actingAs($customerUser)->get(route('my.bookings.receipt', $rental));
        $receiptRes->assertStatus(200);
        $receiptRes->assertSee('Ukuran: XL');
    }
}

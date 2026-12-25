<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Rental;
use App\Models\Sale;
use App\Models\User;
use App\Support\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_can_add_rent_and_sale_items_to_unified_cart_and_checkout_after_login(): void
    {
        $jacket = Item::where('code', 'JKT-001')->firstOrFail();
        $battery = Item::where('code', 'BAT-001')->firstOrFail();
        $initialBatteryStock = $battery->total_stock;

        // Tambah barang sewa (dengan ukuran L) dari katalog sewa
        $resRent = $this->post('/cart/add', [
            'item_id' => $jacket->id,
            'selected_size' => 'L',
            'quantity' => 1,
        ]);
        $resRent->assertRedirect();
        $resRent->assertSessionHas('cart_success');

        // Tambah barang dijual (2 pcs) dari katalog pembelian
        $resSale = $this->post('/cart/add', [
            'item_id' => $battery->id,
            'quantity' => 2,
        ]);
        $resSale->assertRedirect();
        $this->assertEquals(3, Cart::count());

        // Lihat halaman keranjang menampilkan kedua bagian (sewa & beli)
        $cartPage = $this->get('/cart');
        $cartPage->assertStatus(200);
        $cartPage->assertSee($jacket->name);
        $cartPage->assertSee($battery->name);
        $cartPage->assertSee('Masuk Akun');

        // Login sebagai pelanggan dan lakukan 1x checkout gabungan
        $customerUser = User::factory()->create(['role' => 'customer']);
        $startDate = now()->addDays(5)->format('Y-m-d');
        $endDate = now()->addDays(7)->format('Y-m-d');

        $checkoutRes = $this->actingAs($customerUser)->post('/cart/checkout', [
            'name' => 'Pendaki Keranjang',
            'phone' => '081234567890',
            'identity_number' => '3507111204954444',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'payment_method' => 'transfer',
            'notes' => 'Checkout gabungan sewa jaket + beli baterai',
        ]);

        $rental = Rental::latest('id')->first();
        $sale = Sale::latest('id')->first();

        $this->assertNotNull($rental);
        $this->assertNotNull($sale);
        $checkoutRes->assertRedirect(route('cart.success', [
            'rental' => $rental->id,
            'sale' => $sale->id,
        ]));

        // Verifikasi ukuran tersimpan pada rental_item dan stok barang dijual berkurang
        $this->assertDatabaseHas('rental_items', [
            'rental_id' => $rental->id,
            'item_id' => $jacket->id,
            'selected_size' => 'L',
            'quantity' => 1,
        ]);

        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'item_id' => $battery->id,
            'quantity' => 2,
        ]);

        $this->assertEquals($initialBatteryStock - 2, $battery->fresh()->total_stock);
        $this->assertEquals(0, Cart::count());

        // Halaman ringkasan gabungan dapat dibuka dan menampilkan QRIS resmi
        $successPage = $this->actingAs($customerUser)->get(route('cart.success', [
            'rental' => $rental->id,
            'sale' => $sale->id,
        ]));
        $successPage->assertStatus(200);
        $successPage->assertSee($rental->code);
        $successPage->assertSee($sale->code);
        $successPage->assertSee('qris-sagara.jpg');
        $successPage->assertSee('ID1026613041148');

        // Detail booking & pembelian juga menampilkan QRIS resmi
        $this->actingAs($customerUser)->get(route('my.bookings.show', $rental))
            ->assertStatus(200)
            ->assertSee('qris-sagara.jpg');

        $this->actingAs($customerUser)->get(route('my.purchases.show', $sale))
            ->assertStatus(200)
            ->assertSee('qris-sagara.jpg');
    }

    public function test_cart_update_and_remove_work_properly(): void
    {
        $raincoat = Item::where('code', 'JSH-001')->firstOrFail();

        $this->post('/cart/add', [
            'item_id' => $raincoat->id,
            'selected_size' => 'All Size (Fit to XL)',
            'quantity' => 1,
        ]);

        $key = Cart::makeKey($raincoat->id, 'All Size (Fit to XL)');

        $this->patch('/cart/update', [
            'key' => $key,
            'quantity' => 4,
            'selected_size' => 'All Size (Fit to XL)',
        ])->assertRedirect('/cart');

        $this->assertEquals(4, Cart::count());

        $this->delete('/cart/remove', ['key' => $key])->assertRedirect('/cart');
        $this->assertEquals(0, Cart::count());
    }
}

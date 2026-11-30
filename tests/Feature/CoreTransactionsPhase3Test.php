<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoreTransactionsPhase3Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function getAdmin(): User
    {
        return User::where('role', 'admin')->first();
    }

    protected function getStaff(): User
    {
        return User::where('role', 'staff')->first();
    }

    // ==========================================
    // 1. RENTAL INDEX & ACCESS TESTS
    // ==========================================

    public function test_staff_and_admin_can_view_rentals_index(): void
    {
        $staff = $this->getStaff();
        $response = $this->actingAs($staff)->get('/rentals');
        $response->assertStatus(200);
        $response->assertSee('Transaksi Penyewaan');

        $admin = $this->getAdmin();
        $responseAdmin = $this->actingAs($admin)->get('/rentals');
        $responseAdmin->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_rentals(): void
    {
        $response = $this->get('/rentals');
        $response->assertRedirect('/login');
    }

    public function test_rentals_index_can_filter_by_status(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/rentals?status=dipinjam');
        $response->assertStatus(200);
    }

    // ==========================================
    // 2. AVAILABILITY CHECK API TESTS
    // ==========================================

    public function test_check_availability_endpoint_returns_json(): void
    {
        $staff = $this->getStaff();
        $item = Item::first();

        $response = $this->actingAs($staff)->postJson('/rentals/check-availability', [
            'start_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(7)->format('Y-m-d'),
            'items' => [
                ['item_id' => $item->id, 'quantity' => 1],
            ],
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'is_available',
            'duration',
            'total_rental',
            'items_calculated',
        ]);
        $response->assertJson(['is_available' => true, 'duration' => 2]);
    }

    // ==========================================
    // 3. MULTI-ITEM BOOKING CREATION & VALIDATION
    // ==========================================

    public function test_staff_can_create_multi_item_rental_booking(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $itemA = Item::where('total_stock', '>=', 5)->first();
        $itemB = Item::where('id', '!=', $itemA->id)->where('total_stock', '>=', 5)->first();

        $startDate = Carbon::now()->addDays(20)->format('Y-m-d');
        $endDate = Carbon::now()->addDays(22)->format('Y-m-d'); // 2 days

        $postData = [
            'customer_id' => $customer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'items' => [
                ['item_id' => $itemA->id, 'quantity' => 2],
                ['item_id' => $itemB->id, 'quantity' => 1],
            ],
            'deposit' => 50000,
            'initial_payment' => 0,
            'payment_method' => 'transfer',
            'notes' => 'Booking untuk pendakian akhir pekan',
        ];

        $response = $this->actingAs($staff)->post('/rentals', $postData);

        $rental = Rental::where('customer_id', $customer->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($rental);
        $response->assertRedirect("/rentals/{$rental->id}");

        // Assert code format TRX-YYYYMMDD-XXXX
        $this->assertMatchesRegularExpression('/^TRX-\d{8}-\d{4}$/', $rental->code);
        $this->assertEquals('menunggu_konfirmasi', $rental->status);
        $this->assertEquals(50000, (float) $rental->deposit);
        $this->assertEquals(0, (float) $rental->paid_amount);

        // Assert rental items count & calculation
        $expectedTotal = (2 * (float) $itemA->daily_price * 2) + (1 * (float) $itemB->daily_price * 2);
        $this->assertEquals($expectedTotal, (float) $rental->rental_total);
        $this->assertCount(2, $rental->items);

        // Assert status log created
        $this->assertDatabaseHas('rental_status_logs', [
            'rental_id' => $rental->id,
            'from_status' => null,
            'to_status' => 'menunggu_konfirmasi',
        ]);
    }

    public function test_booking_fails_when_item_stock_is_insufficient_for_date_range(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $category = Category::first();

        // Create an item with total stock = 2
        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-LIMITED',
            'name' => 'Tenda Terbatas',
            'daily_price' => 50000,
            'replacement_value' => 500000,
            'total_stock' => 2,
            'damaged_stock' => 0,
        ]);

        $startDate = Carbon::now()->addDays(30)->format('Y-m-d');
        $endDate = Carbon::now()->addDays(32)->format('Y-m-d');

        // First booking takes 2 units and pays DP so status becomes 'dikonfirmasi' (blocking stock)
        $this->actingAs($staff)->post('/rentals', [
            'customer_id' => $customer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'items' => [
                ['item_id' => $item->id, 'quantity' => 2],
            ],
            'deposit' => 0,
            'initial_payment' => 50000, // triggers dikonfirmasi
            'payment_method' => 'tunai',
        ]);

        // Second booking requests 1 more unit on overlapping dates -> MUST FAIL
        $response = $this->actingAs($staff)->from('/rentals/create')->post('/rentals', [
            'customer_id' => $customer->id,
            'start_date' => Carbon::now()->addDays(31)->format('Y-m-d'), // overlaps
            'end_date' => Carbon::now()->addDays(33)->format('Y-m-d'),
            'items' => [
                ['item_id' => $item->id, 'quantity' => 1],
            ],
            'deposit' => 0,
            'initial_payment' => 0,
            'payment_method' => 'tunai',
        ]);

        $response->assertSessionHasErrors('items');
    }

    // ==========================================
    // 4. STATUS TRANSITIONS & LIFECYCLE
    // ==========================================

    public function test_staff_can_confirm_booking(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $item = Item::where('total_stock', '>=', 3)->first();

        // Create rental in menunggu_konfirmasi
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'created_by' => $staff->id,
            'code' => 'TRX-20261005-9901',
            'start_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(12)->format('Y-m-d'),
            'rental_total' => 90000,
            'deposit' => 20000,
            'paid_amount' => 0,
            'status' => 'menunggu_konfirmasi',
            'payment_method' => 'tunai',
        ]);
        RentalItem::create([
            'rental_id' => $rental->id,
            'item_id' => $item->id,
            'quantity' => 1,
            'daily_price' => 30000,
            'subtotal' => 90000,
        ]);

        $response = $this->actingAs($staff)->post("/rentals/{$rental->id}/confirm", [
            'payment_amount' => 45000,
            'payment_method' => 'transfer',
        ]);

        $response->assertRedirect("/rentals/{$rental->id}");
        $rental->refresh();

        $this->assertEquals('dikonfirmasi', $rental->status);
        $this->assertEquals(45000, (float) $rental->paid_amount);

        $this->assertDatabaseHas('rental_status_logs', [
            'rental_id' => $rental->id,
            'from_status' => 'menunggu_konfirmasi',
            'to_status' => 'dikonfirmasi',
        ]);
    }

    public function test_staff_can_process_pickup_handover(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $item = Item::where('total_stock', '>=', 3)->first();

        $rental = Rental::create([
            'customer_id' => $customer->id,
            'created_by' => $staff->id,
            'code' => 'TRX-20261005-9902',
            'start_date' => Carbon::now()->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'rental_total' => 100000,
            'deposit' => 50000,
            'paid_amount' => 50000,
            'status' => 'dikonfirmasi',
            'payment_method' => 'tunai',
        ]);
        RentalItem::create([
            'rental_id' => $rental->id,
            'item_id' => $item->id,
            'quantity' => 1,
            'daily_price' => 50000,
            'subtotal' => 100000,
        ]);

        // Pickup view
        $viewResponse = $this->actingAs($staff)->get("/rentals/{$rental->id}/pickup");
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Serah Terima');

        // Process pickup with balance payment
        $response = $this->actingAs($staff)->post("/rentals/{$rental->id}/pickup", [
            'payment_amount' => 50000,
            'payment_method' => 'tunai',
        ]);

        $response->assertRedirect("/rentals/{$rental->id}");
        $rental->refresh();

        $this->assertEquals('dipinjam', $rental->status);
        $this->assertEquals(100000, (float) $rental->paid_amount);

        $this->assertDatabaseHas('rental_status_logs', [
            'rental_id' => $rental->id,
            'from_status' => 'dikonfirmasi',
            'to_status' => 'dipinjam',
        ]);
    }

    public function test_staff_can_cancel_booking_and_release_stock(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $category = Category::first();

        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-CANCEL-STOCK',
            'name' => 'Carrier Uji Batal',
            'daily_price' => 25000,
            'replacement_value' => 300000,
            'total_stock' => 1,
            'damaged_stock' => 0,
        ]);

        $startDate = Carbon::now()->addDays(40)->format('Y-m-d');
        $endDate = Carbon::now()->addDays(42)->format('Y-m-d');

        // Create booking taking the only available unit and pay DP so status becomes dikonfirmasi (blocking stock)
        $this->actingAs($staff)->post('/rentals', [
            'customer_id' => $customer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'items' => [
                ['item_id' => $item->id, 'quantity' => 1],
            ],
            'deposit' => 0,
            'initial_payment' => 25000,
            'payment_method' => 'tunai',
        ]);

        $rental = Rental::where('customer_id', $customer->id)->latest('id')->first();
        $this->assertNotNull($rental);
        $this->assertEquals('dikonfirmasi', $rental->status);

        // Cancel booking
        $response = $this->actingAs($staff)->post("/rentals/{$rental->id}/cancel", [
            'reason' => 'Pelanggan membatalkan pendakian',
        ]);
        $response->assertRedirect("/rentals/{$rental->id}");
        $rental->refresh();

        $this->assertEquals('dibatalkan', $rental->status);

        // Now another booking for the same item and dates should SUCCEED
        $secondBookingResponse = $this->actingAs($staff)->post('/rentals', [
            'customer_id' => $customer->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'items' => [
                ['item_id' => $item->id, 'quantity' => 1],
            ],
            'deposit' => 0,
            'initial_payment' => 0,
            'payment_method' => 'tunai',
        ]);

        $secondBookingResponse->assertSessionHasNoErrors();
    }

    // ==========================================
    // 5. RETURN INSPECTION, LATE & DAMAGE FEES
    // ==========================================

    public function test_staff_can_view_return_form(): void
    {
        $staff = $this->getStaff();
        $rental = Rental::where('status', 'dipinjam')->first();

        $response = $this->actingAs($staff)->get("/rentals/{$rental->id}/return");
        $response->assertStatus(200);
        $response->assertSee('Pemeriksaan');
        $response->assertSee('Pengembalian Alat');
    }

    public function test_return_process_with_late_fee_and_damaged_item(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $category = Category::first();

        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-RETURN-DAMAGED',
            'name' => 'Tenda Uji Pengembalian',
            'daily_price' => 50000,
            'replacement_value' => 1000000,
            'total_stock' => 5,
            'damaged_stock' => 0,
        ]);

        // Rental ended 2 days ago (late by 2 days)
        $rental = Rental::create([
            'customer_id' => $customer->id,
            'created_by' => $staff->id,
            'code' => 'TRX-20261005-9903',
            'start_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'end_date' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'rental_total' => 200000,
            'deposit' => 100000,
            'paid_amount' => 200000,
            'status' => 'dipinjam',
            'payment_method' => 'tunai',
        ]);

        $rentalItem = RentalItem::create([
            'rental_id' => $rental->id,
            'item_id' => $item->id,
            'quantity' => 2,
            'daily_price' => 50000,
            'subtotal' => 200000,
        ]);

        // Process return:
        // Item condition: 'rusak_ringan' (25% of 1,000,000 * 2 = 500,000)
        // Late days: 2 days * daily rate (100,000) * 1x multiplier = 200,000
        $response = $this->actingAs($staff)->post("/rentals/{$rental->id}/return", [
            'items' => [
                $item->id => [
                    'condition' => 'rusak_ringan',
                    'returned_quantity' => 2,
                ],
            ],
            'settlement_amount' => 600000, // 700k total extra - 100k deposit
            'refund_deposit_amount' => 0,
            'method' => 'tunai',
        ]);

        $response->assertRedirect("/rentals/{$rental->id}");
        $rental->refresh();
        $item->refresh();

        $this->assertEquals('dikembalikan', $rental->status);
        $this->assertNotNull($rental->returned_at);
        $this->assertEquals(200000, (float) $rental->late_fee);
        $this->assertEquals(500000, (float) $rental->damage_fee);
        $this->assertEquals(800000, (float) $rental->paid_amount);

        // Damaged stock must be incremented by 2
        $this->assertEquals(2, $item->damaged_stock);

        // RentalItem condition and fee updated
        $rentalItem->refresh();
        $this->assertEquals('rusak_ringan', $rentalItem->return_condition);
        $this->assertEquals(500000, (float) $rentalItem->damage_fee);

        // Payment record created
        $this->assertDatabaseHas('payments', [
            'rental_id' => $rental->id,
            'amount' => 600000,
            'type' => 'denda',
            'method' => 'tunai',
        ]);
    }

    public function test_return_process_with_lost_item_reduces_total_stock(): void
    {
        $staff = $this->getStaff();
        $customer = Customer::first();
        $category = Category::first();

        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-LOST-ITEM',
            'name' => 'Kompor Uji Hilang',
            'daily_price' => 15000,
            'replacement_value' => 200000,
            'total_stock' => 4,
            'damaged_stock' => 0,
        ]);

        $rental = Rental::create([
            'customer_id' => $customer->id,
            'created_by' => $staff->id,
            'code' => 'TRX-20261005-9904',
            'start_date' => Carbon::now()->subDays(1)->format('Y-m-d'),
            'end_date' => Carbon::now()->format('Y-m-d'),
            'rental_total' => 30000,
            'deposit' => 50000,
            'paid_amount' => 30000,
            'status' => 'dipinjam',
            'payment_method' => 'tunai',
        ]);

        RentalItem::create([
            'rental_id' => $rental->id,
            'item_id' => $item->id,
            'quantity' => 1,
            'daily_price' => 15000,
            'subtotal' => 30000,
        ]);

        // Process return as 'hilang'
        $this->actingAs($staff)->post("/rentals/{$rental->id}/return", [
            'items' => [
                $item->id => [
                    'condition' => 'hilang',
                    'returned_quantity' => 1,
                ],
            ],
            'settlement_amount' => 150000, // 200k replacement - 50k deposit
            'refund_deposit_amount' => 0,
            'method' => 'tunai',
        ]);

        $rental->refresh();
        $item->refresh();

        $this->assertEquals('dikembalikan', $rental->status);
        $this->assertEquals(200000, (float) $rental->damage_fee); // 100% of 200,000

        // Total stock must be reduced from 4 to 3!
        $this->assertEquals(3, $item->total_stock);

        // Audit log stock adjustment created with type 'afkir'
        $this->assertDatabaseHas('stock_adjustments', [
            'item_id' => $item->id,
            'type' => 'afkir',
            'quantity' => 1,
        ]);
    }

    // ==========================================
    // 6. INVOICE & PDF GENERATION TESTS
    // ==========================================

    public function test_staff_can_view_invoice_page(): void
    {
        $staff = $this->getStaff();
        $rental = Rental::first();

        $response = $this->actingAs($staff)->get("/rentals/{$rental->id}/invoice");
        $response->assertStatus(200);
        $response->assertSee('NOTA PENYEWAAN');
        $response->assertSee($rental->code);
    }

    public function test_staff_can_download_invoice_pdf(): void
    {
        $staff = $this->getStaff();
        $rental = Rental::first();

        $response = $this->actingAs($staff)->get("/rentals/{$rental->id}/invoice?pdf=1");
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    // ==========================================
    // 7. REPAIR MODULE (DAMAGED STOCK / AFKIR)
    // ==========================================

    public function test_staff_and_admin_can_access_repairs_index(): void
    {
        $staff = $this->getStaff();
        $response = $this->actingAs($staff)->get('/repairs');
        $response->assertStatus(200);
        $response->assertSee('Modul Perbaikan');

        $admin = $this->getAdmin();
        $responseAdmin = $this->actingAs($admin)->get('/repairs');
        $responseAdmin->assertStatus(200);
    }

    public function test_staff_can_mark_repair_as_completed(): void
    {
        $staff = $this->getStaff();
        $category = Category::first();

        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-REPAIR',
            'name' => 'Tenda Dalam Perbaikan',
            'daily_price' => 40000,
            'replacement_value' => 800000,
            'total_stock' => 3,
            'damaged_stock' => 2,
        ]);

        $response = $this->actingAs($staff)->post("/repairs/{$item->id}/complete", [
            'quantity' => 2,
            'note' => 'Frame telah diganti baru dan dibersihkan',
        ]);

        $response->assertRedirect('/repairs');
        $item->refresh();

        // Damaged stock should decrease to 0
        $this->assertEquals(0, $item->damaged_stock);

        // Stock adjustment log created
        $this->assertDatabaseHas('stock_adjustments', [
            'item_id' => $item->id,
            'type' => 'perbaikan_selesai',
            'quantity' => 2,
        ]);
    }

    public function test_staff_can_afkir_unrepairable_damaged_item(): void
    {
        $staff = $this->getStaff();
        $category = Category::first();

        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-AFKIR',
            'name' => 'Carrier Rusak Parah',
            'daily_price' => 30000,
            'replacement_value' => 600000,
            'total_stock' => 5,
            'damaged_stock' => 2,
        ]);

        $response = $this->actingAs($staff)->post("/repairs/{$item->id}/afkir", [
            'quantity' => 1,
            'note' => 'Busa punggung hancur dan kain sobek parah',
        ]);

        $response->assertRedirect('/repairs');
        $item->refresh();

        // Damaged stock reduced by 1, total stock reduced by 1
        $this->assertEquals(1, $item->damaged_stock);
        $this->assertEquals(4, $item->total_stock);

        // Stock adjustment log created
        $this->assertDatabaseHas('stock_adjustments', [
            'item_id' => $item->id,
            'type' => 'afkir',
            'quantity' => 1,
        ]);
    }

    public function test_cannot_complete_more_repairs_than_damaged_stock(): void
    {
        $staff = $this->getStaff();
        $category = Category::first();

        $item = Item::create([
            'category_id' => $category->id,
            'code' => 'TEST-REPAIR-EXCEED',
            'name' => 'Matras Rusak',
            'daily_price' => 10000,
            'replacement_value' => 100000,
            'total_stock' => 5,
            'damaged_stock' => 1,
        ]);

        $response = $this->actingAs($staff)->post("/repairs/{$item->id}/complete", [
            'quantity' => 5, // exceeds damaged_stock of 1
            'note' => 'Perbaikan berlebih',
        ]);

        $response->assertSessionHasErrors('quantity');
        $item->refresh();
        $this->assertEquals(1, $item->damaged_stock);
    }
}

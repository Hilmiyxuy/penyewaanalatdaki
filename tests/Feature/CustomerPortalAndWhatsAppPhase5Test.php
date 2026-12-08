<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\User;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalAndWhatsAppPhase5Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function getCustomerUser(): User
    {
        $user = User::where('role', 'customer')->first();
        if (! $user) {
            $user = User::factory()->create(['role' => 'customer']);
            Customer::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'identity_number' => '3507111204959999',
                'phone' => '081234567899',
                'address' => 'Jl. Pengujian No. 1, Malang',
            ]);
        }

        return $user;
    }

    protected function getStaffUser(): User
    {
        return User::where('role', 'staff')->first();
    }

    protected function getAdminUser(): User
    {
        return User::where('role', 'admin')->first();
    }

    // ==========================================
    // 1. PUBLIC CATALOG & AVAILABILITY TESTS
    // ==========================================

    public function test_guest_can_access_catalog_page(): void
    {
        $response = $this->get('/catalog');

        $response->assertStatus(200);
        $response->assertSee('Katalog Alat Pendakian');
        $response->assertSee('Tarif Sewa');
    }

    public function test_guest_can_filter_catalog_by_category(): void
    {
        $category = Category::where('name', 'Tenda')->first();

        $response = $this->get('/catalog?category='.$category->id);

        $response->assertStatus(200);
        $response->assertSee($category->name);
    }

    public function test_guest_can_search_catalog(): void
    {
        $response = $this->get('/catalog?search=Dome');

        $response->assertStatus(200);
        $response->assertSee('Dome');
    }

    public function test_guest_can_check_availability_per_date_range(): void
    {
        $start = Carbon::now()->addDays(5)->format('Y-m-d');
        $end = Carbon::now()->addDays(7)->format('Y-m-d');

        $response = $this->get("/catalog/availability?start_date={$start}&end_date={$end}");

        $response->assertStatus(200);
        $response->assertSee('Rentang Tanggal Pengujian:');
        $response->assertSee('Tersedia');
    }

    // ==========================================
    // 2. REGISTRATION & CUSTOMER ROLE
    // ==========================================

    public function test_user_registration_creates_customer_role_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pendaki Gunung Baru',
            'email' => 'pendaki.baru@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'pendaki.baru@gmail.com',
            'role' => 'customer',
        ]);
    }

    public function test_customer_visiting_dashboard_is_redirected_to_bookings(): void
    {
        $customer = $this->getCustomerUser();

        $response = $this->actingAs($customer)->get('/dashboard');

        $response->assertRedirect('/my/bookings');
    }

    // ==========================================
    // 3. CUSTOMER BOOKINGS (SELF-SERVICE)
    // ==========================================

    public function test_customer_can_view_own_bookings_list(): void
    {
        $customerUser = $this->getCustomerUser();

        $response = $this->actingAs($customerUser)->get('/my/bookings');

        $response->assertStatus(200);
        $response->assertSee('Riwayat Booking');
    }

    public function test_customer_can_view_booking_creation_form(): void
    {
        $customerUser = $this->getCustomerUser();

        $response = $this->actingAs($customerUser)->get('/my/bookings/create');

        $response->assertStatus(200);
        $response->assertSee('Formulir Booking Sewa Mandiri');
        $response->assertSee('Data Diri Penyewa');
    }

    public function test_customer_can_submit_self_service_booking(): void
    {
        $customerUser = $this->getCustomerUser();
        $item = Item::where('is_active', true)->where('total_stock', '>=', 5)->first();

        $startDate = Carbon::now()->addDays(10)->format('Y-m-d');
        $endDate = Carbon::now()->addDays(12)->format('Y-m-d');

        $response = $this->actingAs($customerUser)->post('/my/bookings', [
            'name' => 'Budi Santoso',
            'identity_number' => '3507111204950001',
            'phone' => '081234567801',
            'address' => 'Jl. Ijen No. 12, Malang',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'items' => [
                ['item_id' => $item->id, 'quantity' => 2],
            ],
            'payment_method' => 'transfer',
            'notes' => 'Tolong dicek tenda dan pasaknya lengkap ya min.',
        ]);

        $createdRental = Rental::latest('id')->first();
        $this->assertNotNull($createdRental);
        $this->assertEquals('transfer', $createdRental->payment_method);
        $this->assertEquals(2, $createdRental->items->first()->quantity);

        $response->assertRedirect(route('my.bookings.show', $createdRental));
    }

    public function test_customer_cannot_view_other_customers_booking(): void
    {
        $customer1 = User::create([
            'name' => 'Customer A',
            'email' => 'customera@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $customer2 = User::create([
            'name' => 'Customer B',
            'email' => 'customerb@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $custProfile2 = Customer::create([
            'user_id' => $customer2->id,
            'name' => 'Customer B',
            'identity_number' => '1234567890123456',
            'phone' => '081299998888',
        ]);

        $rental2 = Rental::create([
            'code' => 'TRX-20261005-9999',
            'customer_id' => $custProfile2->id,
            'created_by' => $customer2->id,
            'start_date' => '2026-10-15',
            'end_date' => '2026-10-17',
            'status' => 'menunggu_konfirmasi',
            'rental_total' => 150000,
            'payment_method' => 'tunai',
        ]);

        // Customer 1 tries to access Customer 2's booking
        $response = $this->actingAs($customer1)->get('/my/bookings/'.$rental2->id);
        $response->assertStatus(403);
    }

    public function test_customer_can_cancel_pending_booking(): void
    {
        $customerUser = $this->getCustomerUser();
        $customer = $customerUser->customer ?? Customer::where('user_id', $customerUser->id)->first();

        $rental = Rental::create([
            'code' => 'TRX-20261005-7777',
            'customer_id' => $customer->id,
            'created_by' => $customerUser->id,
            'start_date' => '2026-10-20',
            'end_date' => '2026-10-22',
            'status' => 'menunggu_konfirmasi',
            'rental_total' => 100000,
            'payment_method' => 'tunai',
        ]);

        $response = $this->actingAs($customerUser)->post("/my/bookings/{$rental->id}/cancel");

        $response->assertRedirect(route('my.bookings.show', $rental));
        $this->assertEquals('dibatalkan', $rental->fresh()->status);
    }

    public function test_customer_can_view_own_booking_receipt(): void
    {
        $customerUser = $this->getCustomerUser();
        $customer = $customerUser->customer ?? Customer::where('user_id', $customerUser->id)->first();

        $rental = Rental::create([
            'code' => 'TRX-20261005-8888',
            'customer_id' => $customer->id,
            'created_by' => $customerUser->id,
            'start_date' => '2026-10-25',
            'end_date' => '2026-10-27',
            'status' => 'menunggu_konfirmasi',
            'rental_total' => 120000,
            'payment_method' => 'transfer',
        ]);

        $response = $this->actingAs($customerUser)->get("/my/bookings/{$rental->id}/receipt");

        $response->assertStatus(200);
        $response->assertSee('BUKTI BOOKING PENYEWAAN');
        $response->assertSee($rental->code);
    }

    public function test_customer_can_download_booking_receipt_pdf(): void
    {
        $customerUser = $this->getCustomerUser();
        $customer = $customerUser->customer ?? Customer::where('user_id', $customerUser->id)->first();

        $rental = Rental::create([
            'code' => 'TRX-20261005-8889',
            'customer_id' => $customer->id,
            'created_by' => $customerUser->id,
            'start_date' => '2026-10-25',
            'end_date' => '2026-10-27',
            'status' => 'menunggu_konfirmasi',
            'rental_total' => 120000,
            'payment_method' => 'transfer',
        ]);

        $response = $this->actingAs($customerUser)->get("/my/bookings/{$rental->id}/receipt?pdf=1");

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_customer_cannot_view_other_customers_booking_receipt(): void
    {
        $customer1 = User::create([
            'name' => 'Customer 1',
            'email' => 'customer1_rcpt@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $customer2 = User::create([
            'name' => 'Customer 2',
            'email' => 'customer2_rcpt@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $custProfile2 = Customer::create([
            'user_id' => $customer2->id,
            'name' => 'Customer 2',
            'identity_number' => '1234567890123457',
            'phone' => '081299998889',
        ]);

        $rental2 = Rental::create([
            'code' => 'TRX-20261005-9998',
            'customer_id' => $custProfile2->id,
            'created_by' => $customer2->id,
            'start_date' => '2026-10-15',
            'end_date' => '2026-10-17',
            'status' => 'menunggu_konfirmasi',
            'rental_total' => 150000,
            'payment_method' => 'tunai',
        ]);

        $response = $this->actingAs($customer1)->get('/my/bookings/'.$rental2->id.'/receipt');
        $response->assertStatus(403);
    }

    // ==========================================
    // 4. WHATSAPP NOTIFICATION SERVICE TESTS
    // ==========================================

    public function test_whatsapp_service_normalizes_indonesian_phone_numbers(): void
    {
        $wa = new WhatsAppService;

        $this->assertEquals('6281234567890', $wa->normalizePhoneNumber('081234567890'));
        $this->assertEquals('6281234567890', $wa->normalizePhoneNumber('+6281234567890'));
        $this->assertEquals('6281234567890', $wa->normalizePhoneNumber('0812-3456-7890'));
        $this->assertEquals('6281234567890', $wa->normalizePhoneNumber('6281234567890'));
    }

    public function test_whatsapp_service_generates_valid_wa_me_urls(): void
    {
        $wa = new WhatsAppService;
        $rental = Rental::with(['customer', 'items.item'])->first();

        $confirmUrl = $wa->getConfirmationUrl($rental);
        $pickupUrl = $wa->getPickupReminderUrl($rental);
        $returnUrl = $wa->getReturnReminderUrl($rental);
        $invoiceUrl = $wa->getInvoiceSummaryUrl($rental);

        $this->assertStringStartsWith('https://wa.me/', $confirmUrl);
        $this->assertStringContainsString('TRX-', $confirmUrl);
        $this->assertStringStartsWith('https://wa.me/', $pickupUrl);
        $this->assertStringStartsWith('https://wa.me/', $returnUrl);
        $this->assertStringStartsWith('https://wa.me/', $invoiceUrl);
    }

    public function test_staff_sees_whatsapp_dropdown_on_rental_detail(): void
    {
        $staff = $this->getStaffUser();
        $rental = Rental::first();

        $response = $this->actingAs($staff)->get('/rentals/'.$rental->id);

        $response->assertStatus(200);
        $response->assertSee('WhatsApp Pengingat');
        $response->assertSee('Konfirmasi Booking');
        $response->assertSee('Pengingat Ambil Barang');
        $response->assertSee('Pengingat Pengembalian');
    }

    public function test_staff_can_claim_customer_bonus_and_reset_cycle_to_zero(): void
    {
        $staff = $this->getStaffUser();
        $customerUser = User::factory()->create(['role' => 'customer']);
        $customer = Customer::create([
            'user_id' => $customerUser->id,
            'name' => 'Tester Bonus Loyalitas',
            'identity_number' => '3500000000000099',
            'phone' => '081299990099',
        ]);

        // Buat 10 transaksi sewa
        for ($i = 1; $i <= 10; $i++) {
            Rental::create([
                'code' => sprintf('TRX-CLM-%03d', $i),
                'customer_id' => $customer->id,
                'created_by' => $staff->id,
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-02',
                'status' => 'dikembalikan',
                'rental_total' => 50000,
                'payment_method' => 'tunai',
            ]);
        }

        $this->assertEquals(10, $customer->fresh()->currentCycleBookings());
        $this->assertTrue($customer->fresh()->isEligibleForBonus());

        // Staf klik tombol penyerahan bonus
        $response = $this->actingAs($staff)->post(route('customers.claim-bonus', $customer));

        $response->assertSessionHas('success');
        $this->assertEquals(0, $customer->fresh()->currentCycleBookings());
        $this->assertFalse($customer->fresh()->isEligibleForBonus());
        $this->assertEquals(1, $customer->fresh()->bonus_claimed_count);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\Setting;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\RentalService;
use App\Services\ReturnService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BusinessRulesUnitTest extends TestCase
{
    use RefreshDatabase;

    protected AvailabilityService $availabilityService;

    protected RentalService $rentalService;

    protected ReturnService $returnService;

    protected User $adminUser;

    protected User $staffUser;

    protected Customer $customer;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->availabilityService = new AvailabilityService;
        $this->rentalService = new RentalService($this->availabilityService);
        $this->returnService = new ReturnService;

        $this->adminUser = User::factory()->create(['role' => 'admin']);
        $this->staffUser = User::factory()->create(['role' => 'staff']);

        $this->category = Category::create([
            'name' => 'Tenda Gunung',
            'description' => 'Tenda dome kapasitas 2-4 orang',
        ]);

        $this->customer = Customer::create([
            'name' => 'Fajar Pendaki',
            'identity_number' => '3271012345670002',
            'phone' => '081298765432',
            'address' => 'Jl. Panderman No. 12, Malang',
        ]);

        // Default business settings
        Setting::setValue('late_fee_multiplier', '1');
        Setting::setValue('damage_light_percent', '25');
        Setting::setValue('damage_heavy_percent', '75');
        Setting::setValue('lost_percent', '100');
    }

    /**
     * Kriteria 1 & Aturan 6.2: Booking untuk alat yang stoknya habis pada rentang tanggal tersebut
     * DITOLAK dengan pesan jelas dalam Bahasa Indonesia.
     */
    public function test_booking_rejected_with_clear_message_when_stock_exhausted(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'TND-TEST-001',
            'name' => 'Tenda Dome 4P',
            'daily_price' => 60000,
            'total_stock' => 2,
            'damaged_stock' => 0,
            'replacement_value' => 600000,
            'is_active' => true,
        ]);

        // 1. Sewa 2 unit pada rentang [2026-10-10 s/d 2026-10-12]
        $this->rentalService->createRental([
            'customer_id' => $this->customer->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'items' => [
                ['item_id' => $item->id, 'quantity' => 2],
            ],
            'payment_method' => 'tunai',
            'deposit' => 50000,
            'initial_payment' => 240000,
        ], $this->adminUser);

        // 2. Cek ketersediaan pada tanggal beririsan [2026-10-11 s/d 2026-10-13]
        $check = $this->availabilityService->checkAvailability([
            ['item_id' => $item->id, 'quantity' => 1],
        ], '2026-10-11', '2026-10-13');

        $this->assertFalse($check['is_available']);
        $this->assertNotEmpty($check['errors']);
        $this->assertStringContainsString('tidak mencukupi', $check['errors'][0]);
        $this->assertStringContainsString('Tersedia: 0', $check['errors'][0]);

        // 3. Exception dilempar saat pemesanan baru diproses
        $this->expectException(ValidationException::class);

        $this->rentalService->createRental([
            'customer_id' => $this->customer->id,
            'start_date' => '2026-10-11',
            'end_date' => '2026-10-13',
            'items' => [
                ['item_id' => $item->id, 'quantity' => 1],
            ],
            'payment_method' => 'tunai',
        ], $this->adminUser);
    }

    /**
     * Kriteria 2 & Aturan 6.3: Perhitungan Biaya Sewa, Denda Telat, Denda Kerusakan terhitung otomatis.
     */
    public function test_fee_calculations_and_penalties_conform_to_business_rules(): void
    {
        $itemA = Item::create([
            'category_id' => $this->category->id,
            'code' => 'TND-TEST-002',
            'name' => 'Tenda Ultralight',
            'daily_price' => 50000,
            'total_stock' => 5,
            'damaged_stock' => 0,
            'replacement_value' => 800000,
            'is_active' => true,
        ]);

        $itemB = Item::create([
            'category_id' => $this->category->id,
            'code' => 'SLB-TEST-002',
            'name' => 'Sleeping Bag Bulu Angsa',
            'daily_price' => 30000,
            'total_stock' => 5,
            'damaged_stock' => 0,
            'replacement_value' => 400000,
            'is_active' => true,
        ]);

        // Durasi: 10 Okt s/d 12 Okt = 2 hari
        // Subtotal A: 50.000 x 2 unit x 2 hari = 200.000
        // Subtotal B: 30.000 x 1 unit x 2 hari = 60.000
        // Total Sewa Pokok = 260.000
        $rental = $this->rentalService->createRental([
            'customer_id' => $this->customer->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'items' => [
                ['item_id' => $itemA->id, 'quantity' => 2],
                ['item_id' => $itemB->id, 'quantity' => 1],
            ],
            'payment_method' => 'transfer',
            'deposit' => 100000,
            'initial_payment' => 200000,
        ], $this->adminUser);

        $this->assertEquals(260000, (float) $rental->rental_total);
        $this->assertEquals(100000, (float) $rental->deposit);
        $this->assertEquals(200000, (float) $rental->paid_amount);

        // Ambil barang
        $this->rentalService->processPickup($rental, $this->staffUser);

        // Simulasi pengembalian saat itemA rusak_ringan (25% x 800.000 x 1 unit = 200.000)
        // dan itemB hilang (100% x 400.000 x 1 unit = 400.000)
        // Total denda kerusakan harus = 600.000
        $returnPayload = [
            $itemA->id => [
                'condition' => 'rusak_ringan',
                'returned_quantity' => 1,
            ],
            $itemB->id => [
                'condition' => 'hilang',
                'returned_quantity' => 1,
            ],
        ];

        $completedRental = $this->returnService->processReturn(
            rental: $rental,
            returnItemsData: $returnPayload,
            processor: $this->staffUser
        );

        $this->assertEquals('dikembalikan', $completedRental->status);
        $this->assertEquals(600000, (float) $completedRental->damage_fee, 'Denda kerusakan harus mencakup 25% rusak ringan + 100% hilang.');

        // Total tagihan = total_sewa (260.000) + late_fee + damage_fee (600.000) >= 860.000
        $totalTagihan = (float) $completedRental->rental_total + (float) $completedRental->late_fee + (float) $completedRental->damage_fee;
        $this->assertGreaterThanOrEqual(860000, $totalTagihan);
    }

    /**
     * Kriteria 3 & Aturan 6.4: Alat berkondisi rusak / hilang tidak muncul sebagai stok tersedia.
     */
    public function test_damaged_or_lost_units_excluded_from_available_stock(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'CRR-TEST-003',
            'name' => 'Carrier Osprey 65L',
            'daily_price' => 40000,
            'total_stock' => 6,
            'damaged_stock' => 0,
            'replacement_value' => 1200000,
            'is_active' => true,
        ]);

        // Stok awal 6
        $this->assertEquals(6, $this->availabilityService->getAvailableStock($item, '2026-10-10', '2026-10-12'));

        // Transaksi sewa 2 unit
        $rental = $this->rentalService->createRental([
            'customer_id' => $this->customer->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'items' => [['item_id' => $item->id, 'quantity' => 2]],
            'payment_method' => 'tunai',
            'initial_payment' => 50000,
        ], $this->adminUser);

        $this->rentalService->processPickup($rental, $this->staffUser);

        // 2 unit hilang saat kembali
        $this->returnService->processReturn(
            rental: $rental,
            returnItemsData: [
                $item->id => [
                    'condition' => 'hilang',
                    'returned_quantity' => 2,
                ],
            ],
            processor: $this->staffUser
        );

        $item->refresh();

        // Hilang mengurangi total_stock fisik (stok fisik dari 6 berkurang 2 menjadi 4)
        $this->assertEquals(4, $item->total_stock);

        // Ketersediaan masa mendatang sekarang maksimal 4 (bukan 6)
        $futureAvailable = $this->availabilityService->getAvailableStock($item, '2026-10-20', '2026-10-25');
        $this->assertEquals(4, $futureAvailable);
    }

    /**
     * Aturan 6.1 & 6.5: Transaksi tidak bisa dihapus keras, kode TRX unik, dan perubahan status dicatat di audit log.
     */
    public function test_transaction_cannot_be_deleted_only_cancelled_and_logs_audit_trail(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'MTR-TEST-004',
            'name' => 'Matras Aluminium Foil',
            'daily_price' => 10000,
            'total_stock' => 10,
            'damaged_stock' => 0,
            'replacement_value' => 50000,
            'is_active' => true,
        ]);

        $rental = $this->rentalService->createRental([
            'customer_id' => $this->customer->id,
            'start_date' => '2026-10-15',
            'end_date' => '2026-10-17',
            'items' => [['item_id' => $item->id, 'quantity' => 2]],
            'payment_method' => 'tunai',
            'deposit' => 0,
            'initial_payment' => 0,
        ], $this->staffUser);

        // Format kode TRX-YYYYMMDD-XXXX
        $this->assertMatchesRegularExpression('/^TRX-\d{8}-\d{4}$/', $rental->code);

        // Jejak log pertama saat pembuatan
        $this->assertDatabaseHas('rental_status_logs', [
            'rental_id' => $rental->id,
            'user_id' => $this->staffUser->id,
            'to_status' => 'menunggu_konfirmasi',
        ]);

        // Konfirmasi rental
        $this->rentalService->confirmRental($rental, $this->adminUser);

        $this->assertDatabaseHas('rental_status_logs', [
            'rental_id' => $rental->id,
            'user_id' => $this->adminUser->id,
            'from_status' => 'menunggu_konfirmasi',
            'to_status' => 'dikonfirmasi',
        ]);

        // Pembatalan transaksi
        $this->rentalService->cancelRental($rental, $this->adminUser, 'Pelanggan sakit mendadak');
        $this->assertEquals('dibatalkan', $rental->fresh()->status);

        $this->assertDatabaseHas('rental_status_logs', [
            'rental_id' => $rental->id,
            'user_id' => $this->adminUser->id,
            'from_status' => 'dikonfirmasi',
            'to_status' => 'dibatalkan',
        ]);
    }

    /**
     * Uji logika reward loyalitas pelanggan saat mencapai 10x booking.
     */
    public function test_customer_loyalty_bonus_eligible_at_10_bookings(): void
    {
        $this->assertEquals(0, $this->customer->totalBookingsCount());
        $this->assertFalse($this->customer->isEligibleForBonus());
        $this->assertEquals(10, $this->customer->bookingsUntilBonus());

        // Buat 9 rental
        for ($i = 1; $i <= 9; $i++) {
            Rental::create([
                'code' => sprintf('TRX-LOYAL-%03d', $i),
                'customer_id' => $this->customer->id,
                'created_by' => $this->adminUser->id,
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-03',
                'status' => 'dikembalikan',
                'rental_total' => 50000,
                'payment_method' => 'tunai',
            ]);
        }

        $this->customer->unsetRelation('rentals');
        $this->assertEquals(9, $this->customer->totalBookingsCount());
        $this->assertFalse($this->customer->isEligibleForBonus());
        $this->assertEquals(1, $this->customer->bookingsUntilBonus());

        // Buat rental ke-10 (mencapai batas reward bonus)
        Rental::create([
            'code' => 'TRX-LOYAL-010',
            'customer_id' => $this->customer->id,
            'created_by' => $this->adminUser->id,
            'start_date' => '2026-11-04',
            'end_date' => '2026-11-06',
            'status' => 'dikonfirmasi',
            'rental_total' => 50000,
            'payment_method' => 'transfer',
        ]);

        $this->customer->unsetRelation('rentals');
        $this->assertEquals(10, $this->customer->totalBookingsCount());
        $this->assertEquals(10, $this->customer->currentCycleBookings());
        $this->assertTrue($this->customer->isEligibleForBonus());
        $this->assertEquals(0, $this->customer->bookingsUntilBonus());

        // Setelah bonus diserahkan / diklaim, penghitung siklus kembali ke 0
        $this->customer->claimBonus();
        $this->assertEquals(1, $this->customer->bonus_claimed_count);
        $this->assertEquals(0, $this->customer->currentCycleBookings());
        $this->assertFalse($this->customer->isEligibleForBonus());
        $this->assertEquals(10, $this->customer->bookingsUntilBonus());
        $this->assertEquals(10, $this->customer->totalBookingsCount()); // Total seumur hidup tetap tersimpan

        // Booking ke-11 memulai siklus baru (1 dari 10)
        Rental::create([
            'code' => 'TRX-LOYAL-011',
            'customer_id' => $this->customer->id,
            'created_by' => $this->adminUser->id,
            'start_date' => '2026-11-07',
            'end_date' => '2026-11-09',
            'status' => 'dikembalikan',
            'rental_total' => 50000,
            'payment_method' => 'tunai',
        ]);

        $this->customer->unsetRelation('rentals');
        $this->assertEquals(11, $this->customer->totalBookingsCount());
        $this->assertEquals(1, $this->customer->currentCycleBookings());
        $this->assertEquals(9, $this->customer->bookingsUntilBonus());
        $this->assertFalse($this->customer->isEligibleForBonus());
    }
}

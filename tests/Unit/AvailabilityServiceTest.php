<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\RentalItem;
use App\Models\User;
use App\Services\AvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AvailabilityService $service;

    protected User $user;

    protected Customer $customer;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AvailabilityService;

        $this->user = User::factory()->create(['role' => 'admin']);
        $this->category = Category::create(['name' => 'Tenda']);
        $this->customer = Customer::create([
            'name' => 'Andi Pendaki',
            'identity_number' => '3501234567890001',
            'phone' => '081234567890',
        ]);
    }

    /**
     * Uji kasus 1: Rentang tanggal beririsan memblokir stok sesuai formula Bagian 6.2.
     */
    public function test_date_range_overlap_blocks_stock(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'TND-TEST-01',
            'name' => 'Tenda Dome 4P',
            'daily_price' => 50000,
            'total_stock' => 5,
            'damaged_stock' => 0,
            'replacement_value' => 500000,
            'is_active' => true,
        ]);

        // Booking A: [2026-10-10 s/d 2026-10-12] status 'dikonfirmasi' menyewa 3 unit
        $rental = Rental::create([
            'code' => 'TRX-20261010-0001',
            'customer_id' => $this->customer->id,
            'created_by' => $this->user->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'status' => 'dikonfirmasi',
            'rental_total' => 450000,
            'payment_method' => 'tunai',
        ]);

        RentalItem::create([
            'rental_id' => $rental->id,
            'item_id' => $item->id,
            'quantity' => 3,
            'daily_price' => 50000,
            'subtotal' => 450000,
        ]);

        // Kasus Beririsan: [2026-10-11 s/d 2026-10-14] -> Sisa tersedia harus 5 - 3 = 2 unit
        $availableOverlap = $this->service->getAvailableStock($item, '2026-10-11', '2026-10-14');
        $this->assertEquals(2, $availableOverlap, 'Rentang beririsan harus mengurangi stok.');

        // Kasus TIDAK Beririsan: [2026-10-13 s/d 2026-10-15] -> Stok tetap penuh 5 unit
        $availableNoOverlap = $this->service->getAvailableStock($item, '2026-10-13', '2026-10-15');
        $this->assertEquals(5, $availableNoOverlap, 'Rentang tidak beririsan tidak boleh memblokir stok.');
    }

    /**
     * Uji kasus 2: Stok habis pada tanggal beririsan ditolak dengan pesan jelas.
     */
    public function test_out_of_stock_rejected(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'KMP-TEST-01',
            'name' => 'Kompor Portable',
            'daily_price' => 15000,
            'total_stock' => 2,
            'damaged_stock' => 0,
            'replacement_value' => 150000,
            'is_active' => true,
        ]);

        // Sewa aktif 2 unit (menghabiskan seluruh stok fisik)
        $rental = Rental::create([
            'code' => 'TRX-20261010-0002',
            'customer_id' => $this->customer->id,
            'created_by' => $this->user->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'status' => 'dipinjam',
            'rental_total' => 90000,
            'payment_method' => 'tunai',
        ]);

        RentalItem::create([
            'rental_id' => $rental->id,
            'item_id' => $item->id,
            'quantity' => 2,
            'daily_price' => 15000,
            'subtotal' => 90000,
        ]);

        $available = $this->service->getAvailableStock($item, '2026-10-10', '2026-10-12');
        $this->assertEquals(0, $available, 'Stok harus 0 saat seluruh unit sedang disewa.');

        $check = $this->service->checkAvailability([
            ['item_id' => $item->id, 'quantity' => 1],
        ], '2026-10-10', '2026-10-12');

        $this->assertFalse($check['is_available']);
        $this->assertNotEmpty($check['errors']);
        $this->assertStringContainsString('tidak mencukupi', $check['errors'][0]);
    }

    /**
     * Uji kasus 3: Alat rusak/dalam perbaikan otomatis mengurangi stok tersedia.
     */
    public function test_damaged_stock_reduces_availability(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'CRR-TEST-01',
            'name' => 'Carrier 60L',
            'daily_price' => 30000,
            'total_stock' => 10,
            'damaged_stock' => 4, // 4 unit rusak
            'replacement_value' => 600000,
            'is_active' => true,
        ]);

        // Tidak ada sewa aktif, ketersediaan murni 10 - 4 = 6 unit
        $available = $this->service->getAvailableStock($item, '2026-10-10', '2026-10-12');
        $this->assertEquals(6, $available);

        // Jika minta 7 unit, harus ditolak
        $checkReject = $this->service->checkAvailability([
            ['item_id' => $item->id, 'quantity' => 7],
        ], '2026-10-10', '2026-10-12');
        $this->assertFalse($checkReject['is_available']);

        // Jika minta 6 unit, harus diterima
        $checkAccept = $this->service->checkAvailability([
            ['item_id' => $item->id, 'quantity' => 6],
        ], '2026-10-10', '2026-10-12');
        $this->assertTrue($checkAccept['is_available']);
    }

    /**
     * Uji kasus 4: Booking dibatalkan atau menunggu konfirmasi melepaskan/tidak memblokir stok.
     */
    public function test_cancelled_or_unconfirmed_booking_does_not_block_stock(): void
    {
        $item = Item::create([
            'category_id' => $this->category->id,
            'code' => 'HLP-TEST-01',
            'name' => 'Headlamp Outdoor',
            'daily_price' => 10000,
            'total_stock' => 4,
            'damaged_stock' => 0,
            'replacement_value' => 80000,
            'is_active' => true,
        ]);

        // 1. Booking Dibatalkan
        $cancelledRental = Rental::create([
            'code' => 'TRX-20261010-0003',
            'customer_id' => $this->customer->id,
            'created_by' => $this->user->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'status' => 'dibatalkan',
            'rental_total' => 120000,
            'payment_method' => 'tunai',
        ]);

        RentalItem::create([
            'rental_id' => $cancelledRental->id,
            'item_id' => $item->id,
            'quantity' => 4,
            'daily_price' => 10000,
            'subtotal' => 120000,
        ]);

        // 2. Booking Menunggu Konfirmasi (belum memblokir stok sesuai Bagian 6.1)
        $pendingRental = Rental::create([
            'code' => 'TRX-20261010-0004',
            'customer_id' => $this->customer->id,
            'created_by' => $this->user->id,
            'start_date' => '2026-10-10',
            'end_date' => '2026-10-12',
            'status' => 'menunggu_konfirmasi',
            'rental_total' => 120000,
            'payment_method' => 'tunai',
        ]);

        RentalItem::create([
            'rental_id' => $pendingRental->id,
            'item_id' => $item->id,
            'quantity' => 4,
            'daily_price' => 10000,
            'subtotal' => 120000,
        ]);

        // Seluruh 4 unit harus tetap tersedia
        $available = $this->service->getAvailableStock($item, '2026-10-10', '2026-10-12');
        $this->assertEquals(4, $available, 'Booking berstatus dibatalkan dan menunggu_konfirmasi tidak boleh memblokir stok.');
    }
}

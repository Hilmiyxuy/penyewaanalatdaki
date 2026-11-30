<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Item;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationPhase1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test database seeding counts match Phase 1 requirements.
     */
    public function test_seed_data_meets_specifications(): void
    {
        // 1. Demo accounts
        $admin = User::where('email', 'admin@demo.test')->first();
        $this->assertNotNull($admin, 'Akun demo admin harus ada.');
        $this->assertEquals('admin', $admin->role);

        $staff = User::where('email', 'staf@demo.test')->first();
        $this->assertNotNull($staff, 'Akun demo staf harus ada.');
        $this->assertEquals('staff', $staff->role);

        // 2. Categories
        $categoryCount = Category::count();
        $this->assertGreaterThanOrEqual(8, $categoryCount, 'Minimal 8 kategori sesuai Bagian 10.');

        // 3. Items (minimal 15 item)
        $itemCount = Item::count();
        $this->assertGreaterThanOrEqual(15, $itemCount, 'Minimal 15 item alat sesuai Bagian 10.');

        // 4. Customers (minimal 10 pelanggan)
        $customerCount = Customer::count();
        $this->assertGreaterThanOrEqual(10, $customerCount, 'Minimal 10 pelanggan sesuai Bagian 10.');

        // 5. Rentals (minimal 60 transaksi dummy)
        $rentalCount = Rental::count();
        $this->assertGreaterThanOrEqual(60, $rentalCount, 'Minimal 60 transaksi dummy sesuai Bagian 10.');
    }

    /**
     * Test admin login and dashboard access.
     */
    public function test_admin_can_login_and_access_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@demo.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');

        $admin = User::where('email', 'admin@demo.test')->first();
        $dashboardResponse = $this->actingAs($admin)->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Admin Sagara');
        $dashboardResponse->assertSee('Dasbor');
    }

    /**
     * Test staff login and dashboard access.
     */
    public function test_staff_can_login_and_access_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'staf@demo.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');

        $staff = User::where('email', 'staf@demo.test')->first();
        $dashboardResponse = $this->actingAs($staff)->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Staf Konter Sagara');
        $dashboardResponse->assertSee('Dasbor');
    }

    /**
     * Test guest cannot access dashboard.
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }
}

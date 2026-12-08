<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsAndAdminPhase4Test extends TestCase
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
    // 1. DASHBOARD ACCESS & ROLE VIEWS
    // ==========================================

    public function test_admin_can_access_dashboard_with_financial_metrics(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dasbor Operasional & Analisis', false);
        $response->assertSee('Administrator / Pemilik Usaha');
        $response->assertSee('Pendapatan Bulan Ini');
        $response->assertSee('dashboardRevenueChart');
    }

    public function test_staff_can_access_dashboard_with_operational_metrics(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Staf Konter Petugas Rental');
        $response->assertSee('Operasional Hari Ini');
        $response->assertDontSee('dashboardRevenueChart');
    }

    public function test_unauthenticated_user_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    // ==========================================
    // 2. FINANCIAL REPORTS & EXPORT TESTS
    // ==========================================

    public function test_admin_can_view_finance_report(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/reports/finance');

        $response->assertStatus(200);
        $response->assertSee('Laporan Keuangan', false);
        $response->assertSee('Total Omzet / Kotor');
        $response->assertSee('Export Excel (.csv)');
        $response->assertSee('Unduh PDF');
    }

    public function test_finance_report_preset_and_custom_date_filtering(): void
    {
        $admin = $this->getAdmin();

        // Preset: today
        $responseToday = $this->actingAs($admin)->get('/reports/finance?preset=today');
        $responseToday->assertStatus(200);

        // Preset: this_year
        $responseYear = $this->actingAs($admin)->get('/reports/finance?preset=this_year');
        $responseYear->assertStatus(200);

        // Custom date range
        $responseCustom = $this->actingAs($admin)->get('/reports/finance?start_date=2026-05-01&end_date=2026-10-31');
        $responseCustom->assertStatus(200);
        $responseCustom->assertSee('2026');
    }

    public function test_admin_can_export_finance_excel_csv(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/reports/finance/export-excel?preset=this_month');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('LAPORAN KEUANGAN & PENDAPATAN SEWA', $response->streamedContent());
    }

    public function test_admin_can_export_finance_pdf(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/reports/finance/export-pdf?preset=this_month');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_staff_cannot_access_finance_reports(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/reports/finance');
        $response->assertStatus(403);

        $responseExcel = $this->actingAs($staff)->get('/reports/finance/export-excel');
        $responseExcel->assertStatus(403);

        $responsePdf = $this->actingAs($staff)->get('/reports/finance/export-pdf');
        $responsePdf->assertStatus(403);
    }

    // ==========================================
    // 3. ANALYTICS REPORTS & CHARTS
    // ==========================================

    public function test_admin_can_view_analytics_dashboard(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/reports/analytics');

        $response->assertStatus(200);
        $response->assertSee('Dasbor Analisis Deskriptif', false);
        $response->assertSee('Panel Rekomendasi', false);
        $response->assertSee('monthlyRevenueChart');
        $response->assertSee('categoryPieChart');
        $response->assertSee('topItemsChart');
        $response->assertSee('busyDaysChart');
    }

    public function test_staff_cannot_access_analytics_reports(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/reports/analytics');
        $response->assertStatus(403);
    }

    // ==========================================
    // 4. USER MANAGEMENT CRUD
    // ==========================================

    public function test_admin_can_view_users_list(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/users');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna Sistem');
        $response->assertSee($admin->name);
    }

    public function test_admin_can_create_new_staff_user(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->post('/users', [
            'name' => 'Budi Staf Baru',
            'email' => 'budi.baru@sagaraoutdoor.com',
            'role' => 'staff',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'budi.baru@sagaraoutdoor.com',
            'name' => 'Budi Staf Baru',
            'role' => 'staff',
        ]);
    }

    public function test_admin_can_update_user_details(): void
    {
        $admin = $this->getAdmin();
        $staff = $this->getStaff();

        $response = $this->actingAs($admin)->put("/users/{$staff->id}", [
            'name' => 'Staf Diperbarui',
            'email' => $staff->email,
            'role' => 'staff',
        ]);

        $response->assertRedirect('/users');
        $staff->refresh();
        $this->assertEquals('Staf Diperbarui', $staff->name);
    }

    public function test_admin_cannot_delete_own_active_account(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->delete("/users/{$admin->id}");

        $response->assertRedirect('/users');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $admin = $this->getAdmin();
        $tempUser = User::create([
            'name' => 'Pengguna Dihapus',
            'email' => 'dihapus@sagaraoutdoor.com',
            'role' => 'staff',
            'password' => bcrypt('password'),
        ]);

        $response = $this->actingAs($admin)->delete("/users/{$tempUser->id}");

        $response->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $tempUser->id]);
    }

    public function test_staff_cannot_access_user_management(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/users');
        $response->assertStatus(403);
    }

    // ==========================================
    // 5. SETTINGS MANAGEMENT
    // ==========================================

    public function test_admin_can_view_and_update_business_settings(): void
    {
        $admin = $this->getAdmin();

        $response = $this->actingAs($admin)->get('/settings');
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Usaha', false);

        $updateResponse = $this->actingAs($admin)->put('/settings', [
            'business_name' => 'Mahameru Adventure Store',
            'business_phone' => '089988776655',
            'business_address' => 'Jl. Semeru No. 99, Malang',
            'late_fee_multiplier' => '1.5',
            'damage_light_percent' => '30',
            'damage_heavy_percent' => '80',
            'lost_percent' => '100',
        ]);

        $updateResponse->assertRedirect('/settings');
        $updateResponse->assertSessionHas('success');

        $this->assertEquals('Mahameru Adventure Store', Setting::get('business_name'));
        $this->assertEquals('1.5', Setting::get('late_fee_multiplier'));
        $this->assertEquals('30', Setting::get('damage_light_percent'));
        $this->assertEquals('80', Setting::get('damage_heavy_percent'));
    }

    public function test_staff_cannot_access_settings(): void
    {
        $staff = $this->getStaff();

        $response = $this->actingAs($staff)->get('/settings');
        $response->assertStatus(403);
    }
}

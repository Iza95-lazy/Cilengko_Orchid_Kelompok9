<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_dashboard_renders_successfully_with_phosphor_icons(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('@phosphor-icons/web', false)
            ->assertSee('css/Dashboard.css', false)
            ->assertSee('Ringkasan website')
            ->assertSee('Statistik pengunjung')
            ->assertSee('Klik marketplace')
            ->assertSee('Katalog anggrek')
            ->assertSee('Pesan masuk')
            ->assertSee('Ulasan pelanggan');
    }

    public function test_admin_dashboard_alias_redirects_to_admin(): void
    {
        $response = $this->actingAs($this->admin())->get('/admin/dashboard');

        $response->assertRedirect('/admin');
    }

    public function test_guest_is_redirected_to_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_partner_cannot_access_admin_dashboard(): void
    {
        $partner = User::factory()->create(['role' => 'partner']);

        $this->actingAs($partner)->get('/admin')->assertForbidden();
    }
}

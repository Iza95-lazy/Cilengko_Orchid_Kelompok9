<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_dashboard_renders_successfully_with_phosphor_icons(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertSee('@phosphor-icons/web', false)
            ->assertSee('css/admin.css', false)
            ->assertSee('Ringkasan website')
            ->assertSee('Statistik pengunjung')
            ->assertSee('Klik marketplace')
            ->assertSee('Katalog anggrek')
            ->assertSee('Phalaenopsis White')
            ->assertSee('Pesan masuk')
            ->assertSee('Ulasan pelanggan');
    }

    public function test_admin_dashboard_alias_redirects_to_admin(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin');
    }
}

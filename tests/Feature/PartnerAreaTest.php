<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_partner_area(): void
    {
        foreach (['/partner', '/partner-product', '/partner-contact'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_cannot_access_partner_area(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach (['/partner', '/partner-product', '/partner-contact'] as $url) {
            $this->actingAs($admin)->get($url)->assertForbidden();
        }
    }

    public function test_partner_can_access_partner_area(): void
    {
        $partner = User::factory()->create(['role' => 'partner']);

        foreach (['/partner', '/partner-product', '/partner-contact'] as $url) {
            $this->actingAs($partner)->get($url)->assertOk();
        }
    }

    public function test_login_and_register_pages_stay_public(): void
    {
        $this->get('/partner-login')->assertOk();
        $this->get('/partner-register')->assertOk();
    }
}

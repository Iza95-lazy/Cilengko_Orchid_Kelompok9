<?php

namespace Tests\Feature;

use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_reviews_from_database(): void
    {
        Testimoni::create([
            'nama_pelanggan' => 'Siti Aminah',
            'role' => 'Florist Bandung',
            'isi_ulasan' => 'Anggreknya segar dan pengiriman rapi.',
            'rating' => 4,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Siti Aminah')
            ->assertSee('Florist Bandung')
            ->assertSee('Anggreknya segar dan pengiriman rapi.')
            ->assertSee('aria-label="Rating 4 dari 5 bintang"', false)
            ->assertDontSee('Aeri Uchinaga');
    }

    public function test_home_shows_empty_state_when_no_reviews_exist(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada ulasan');
    }

    public function test_visitor_can_submit_a_review(): void
    {
        $response = $this->from('/')->post(route('review.store'), [
            'nama_pelanggan' => 'Budi Santoso',
            'role' => 'Plant Collector',
            'isi_ulasan' => 'Bunganya cantik dan tahan lama.',
            'rating' => 5,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('review_success');
        $this->assertDatabaseHas('testimoni', [
            'nama_pelanggan' => 'Budi Santoso',
            'role' => 'Plant Collector',
            'isi_ulasan' => 'Bunganya cantik dan tahan lama.',
            'rating' => 5,
        ]);
    }

    public function test_review_submission_requires_valid_fields(): void
    {
        $response = $this->from('/')->post(route('review.store'), [
            'nama_pelanggan' => '',
            'role' => '',
            'isi_ulasan' => '',
            'rating' => 6,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['nama_pelanggan', 'role', 'isi_ulasan', 'rating']);
        $this->assertDatabaseCount('testimoni', 0);
    }

    public function test_admin_dashboard_shows_dynamic_review_summary(): void
    {
        Testimoni::create([
            'nama_pelanggan' => 'Siti Aminah',
            'role' => 'Florist',
            'isi_ulasan' => 'Bagus sekali.',
            'rating' => 5,
        ]);
        Testimoni::create([
            'nama_pelanggan' => 'Budi Santoso',
            'role' => 'Collector',
            'isi_ulasan' => 'Pengiriman cepat.',
            'rating' => 4,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('4,5 / 5')
            ->assertSee('2 ulasan')
            ->assertSee('dari 2 ulasan')
            ->assertSee('Siti Aminah')
            ->assertDontSee('126 ulasan')
            ->assertDontSee('menunggu persetujuan');
    }
}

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
            'is_approved' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('const reviews = [', false)
            ->assertSee('"nama_pelanggan":"Siti Aminah"', false)
            ->assertSee('"role":"Florist Bandung"', false)
            ->assertSee('"isi_ulasan":"Anggreknya segar dan pengiriman rapi."', false)
            ->assertSee('"rating":4', false)
            ->assertSee('aria-label="Rating ${rating} dari 5 bintang"', false)
            ->assertDontSee('Aeri Uchinaga');
    }

    public function test_home_shows_empty_state_when_no_reviews_exist(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada ulasan');
    }

    public function test_guest_cannot_submit_a_review_and_is_redirected_to_login(): void
    {
        $response = $this->from('/')->post(route('review.store'), [
            'nama_pelanggan' => 'Budi Santoso',
            'role' => 'Plant Collector',
            'isi_ulasan' => 'Bunganya cantik dan tahan lama.',
            'rating' => 5,
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('testimoni', 0);
    }

    public function test_authenticated_partner_can_submit_review_linked_to_account(): void
    {
        $partner = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'role' => 'partner',
        ]);

        $response = $this->actingAs($partner)->from('/')->post(route('review.store'), [
            'nama_pelanggan' => 'Nama Palsu',
            'role' => 'Plant Collector',
            'isi_ulasan' => 'Bunganya cantik dan tahan lama.',
            'rating' => 5,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('review_success');

        $review = Testimoni::firstOrFail();
        $this->assertSame($partner->id, $review->user_id);
        $this->assertSame('Budi Santoso', $review->nama_pelanggan);
        $this->assertSame('Plant Collector', $review->role);
        $this->assertSame('Bunganya cantik dan tahan lama.', $review->isi_ulasan);
        $this->assertSame(5, $review->rating);
        $this->assertFalse($review->is_approved);
        $this->assertTrue($review->user->is($partner));

        // Ulasan baru belum tampil di homepage sebelum disetujui admin.
        $this->get('/')->assertOk()->assertDontSee('Bunganya cantik dan tahan lama.');
    }

    public function test_home_shows_login_prompt_to_guest_and_account_identity_form_to_authenticated_user(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ulasan hanya bisa ditulis oleh pengguna yang sudah masuk')
            ->assertSee('href="' . route('login') . '"', false)
            ->assertDontSee('name="nama_pelanggan"', false)
            ->assertDontSee('action="' . route('review.store') . '"', false);

        $partner = User::factory()->create([
            'name' => 'Sari Melati',
            'email' => 'sari@example.com',
            'role' => 'partner',
        ]);

        $this->actingAs($partner)->get('/')
            ->assertOk()
            ->assertSee('Mengulas sebagai')
            ->assertSee('Sari Melati')
            ->assertSee('sari@example.com')
            ->assertSee('action="' . route('review.store') . '"', false)
            ->assertDontSee('name="nama_pelanggan"', false);
    }

    public function test_review_submission_requires_valid_fields(): void
    {
        $partner = User::factory()->create(['role' => 'partner']);

        $response = $this->actingAs($partner)->from('/')->post(route('review.store'), [
            'role' => '',
            'isi_ulasan' => '',
            'rating' => 6,
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['role', 'isi_ulasan', 'rating']);
        $this->assertDatabaseCount('testimoni', 0);
    }

    public function test_admin_dashboard_shows_dynamic_review_summary(): void
    {
        Testimoni::create([
            'nama_pelanggan' => 'Siti Aminah',
            'role' => 'Florist',
            'isi_ulasan' => 'Bagus sekali.',
            'rating' => 5,
            'is_approved' => true,
        ]);
        Testimoni::create([
            'nama_pelanggan' => 'Budi Santoso',
            'role' => 'Collector',
            'isi_ulasan' => 'Pengiriman cepat.',
            'rating' => 4,
            'is_approved' => true,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('4,5 / 5')
            ->assertSee('2 ulasan')
            ->assertSee('dari 2 ulasan')
            ->assertSee('Siti Aminah')
            ->assertDontSee('126 ulasan');
    }

    public function test_pending_review_is_hidden_until_approved_by_admin(): void
    {
        $review = Testimoni::create([
            'nama_pelanggan' => 'Rina Wijaya',
            'role' => 'Florist',
            'isi_ulasan' => 'Menunggu moderasi.',
            'rating' => 5,
            'is_approved' => false,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get('/')->assertOk()->assertDontSee('Rina Wijaya');

        $this->actingAs($admin)
            ->from(route('admin.reviews'))
            ->patch(route('admin.reviews.approve', $review->id_testimoni))
            ->assertRedirect(route('admin.reviews'));

        $this->assertTrue($review->fresh()->is_approved);
        $this->get('/')->assertOk()->assertSee('Rina Wijaya');
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 ulasan');
    }

    public function test_admin_can_reply_hide_and_delete_review(): void
    {
        $review = Testimoni::create([
            'nama_pelanggan' => 'Dewi Lestari',
            'role' => 'Florist',
            'isi_ulasan' => 'Ulasan untuk dimoderasi.',
            'rating' => 4,
            'is_approved' => true,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.reviews'))
            ->assertOk()
            ->assertSee('Dewi Lestari')
            ->assertSee('Ulasan untuk dimoderasi.');

        $this->actingAs($admin)
            ->from(route('admin.reviews'))
            ->patch(route('admin.reviews.reply', $review->id_testimoni), [
                'admin_reply' => 'Terima kasih atas ulasannya!',
            ])
            ->assertRedirect(route('admin.reviews'));

        $this->assertSame('Terima kasih atas ulasannya!', $review->fresh()->admin_reply);
        $this->get('/')->assertOk()->assertSee('Terima kasih atas ulasannya!');

        $this->actingAs($admin)
            ->from(route('admin.reviews'))
            ->patch(route('admin.reviews.unapprove', $review->id_testimoni))
            ->assertRedirect(route('admin.reviews'));

        $this->assertFalse($review->fresh()->is_approved);
        $this->get('/')->assertOk()->assertDontSee('Dewi Lestari');

        $this->actingAs($admin)
            ->from(route('admin.reviews'))
            ->delete(route('admin.reviews.destroy', $review->id_testimoni))
            ->assertRedirect(route('admin.reviews'));

        $this->assertDatabaseMissing('testimoni', ['id_testimoni' => $review->id_testimoni]);
    }

    public function test_admin_dashboard_shows_pending_review_count(): void
    {
        Testimoni::create([
            'nama_pelanggan' => 'Rina Wijaya',
            'role' => 'Florist',
            'isi_ulasan' => 'Menunggu moderasi.',
            'rating' => 5,
            'is_approved' => false,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('1 ulasan menunggu persetujuan');
    }

    public function test_only_admin_can_access_review_moderation(): void
    {
        $this->get(route('admin.reviews'))->assertRedirect(route('login'));

        $partner = User::factory()->create(['role' => 'partner']);
        $this->actingAs($partner)->get(route('admin.reviews'))->assertForbidden();
    }

    public function test_admin_reviews_can_be_searched_and_filtered_by_status(): void
    {
        Testimoni::create([
            'nama_pelanggan' => 'Rina Wijaya',
            'role' => 'Florist',
            'isi_ulasan' => 'Anggrek cantik dan segar.',
            'rating' => 5,
            'is_approved' => false,
        ]);
        Testimoni::create([
            'nama_pelanggan' => 'Dewi Lestari',
            'role' => 'Collector',
            'isi_ulasan' => 'Pengiriman cepat.',
            'rating' => 5,
            'is_approved' => true,
            'admin_reply' => 'Terima kasih atas kepercayaannya.',
        ]);
        Testimoni::create([
            'nama_pelanggan' => 'Siti Aminah',
            'role' => 'Florist Bandung',
            'isi_ulasan' => 'Kemasan rapi.',
            'rating' => 4,
            'is_approved' => true,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        foreach ([
            'Rina' => 'Rina Wijaya',
            'Terima kasih' => 'Dewi Lestari',
            'Bandung' => 'Siti Aminah',
            'Kemasan rapi' => 'Siti Aminah',
        ] as $search => $expectedName) {
            $response = $this->actingAs($admin)->get(route('admin.reviews', ['search' => $search]));
            $response->assertOk()
                ->assertSee($expectedName)
                ->assertSee('value="' . $search . '"', false);
            $this->assertSame(1, $response->viewData('reviews')->total(), 'Pencarian gagal: ' . $search);
        }

        $pending = $this->actingAs($admin)->get(route('admin.reviews', ['status' => 'pending']));
        $pending->assertOk()
            ->assertSee('Rina Wijaya')
            ->assertDontSee('Dewi Lestari')
            ->assertDontSee('Siti Aminah');
        $this->assertSame(1, $pending->viewData('reviews')->total());
        $this->assertSame([
            'all' => 3,
            'pending' => 1,
            'approved' => 2,
        ], $pending->viewData('counts'));

        $approved = $this->actingAs($admin)->get(route('admin.reviews', ['status' => 'approved']));
        $approved->assertOk();
        $this->assertSame(2, $approved->viewData('reviews')->total());

        $invalid = $this->actingAs($admin)->get(route('admin.reviews', ['status' => 'tidak-ada']));
        $invalid->assertOk();
        $this->assertSame('', $invalid->viewData('status'));
        $this->assertSame(3, $invalid->viewData('reviews')->total());
    }

    public function test_admin_reviews_show_and_search_reviewer_account(): void
    {
        $reviewer = User::factory()->create([
            'name' => 'Akun Pengulas',
            'email' => 'pengulas@example.com',
            'role' => 'partner',
        ]);

        Testimoni::create([
            'user_id' => $reviewer->id,
            'nama_pelanggan' => $reviewer->name,
            'role' => 'Florist',
            'isi_ulasan' => 'Ulasan terverifikasi.',
            'rating' => 5,
            'is_approved' => false,
        ]);
        Testimoni::create([
            'nama_pelanggan' => 'Tamu Lama',
            'role' => 'Collector',
            'isi_ulasan' => 'Ulasan sebelum login wajib.',
            'rating' => 4,
            'is_approved' => true,
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.reviews'))
            ->assertOk()
            ->assertSee('Akun: pengulas@example.com')
            ->assertSee('Tanpa akun');

        $search = $this->actingAs($admin)
            ->get(route('admin.reviews', ['search' => 'pengulas@example.com']));

        $search->assertOk()
            ->assertSee('Akun Pengulas')
            ->assertDontSee('Tamu Lama');
        $this->assertSame(1, $search->viewData('reviews')->total());
    }

    public function test_admin_reviews_paginate_ten_per_page_and_keep_query_string(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Testimoni::create([
                'nama_pelanggan' => sprintf('Pelanggan %02d', $i),
                'role' => 'Florist',
                'isi_ulasan' => 'Ulasan ke-' . $i,
                'rating' => 5,
                'is_approved' => true,
            ]);
        }

        $admin = User::factory()->create(['role' => 'admin']);

        $firstPage = $this->actingAs($admin)->get(route('admin.reviews', [
            'status' => 'approved',
            'search' => 'Pelanggan',
        ]));

        $firstPage->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 12 ulasan', false)
            ->assertSee('Pelanggan 12')
            ->assertDontSee('Pelanggan 01');

        $paginator = $firstPage->viewData('reviews');
        $this->assertSame(12, $paginator->total());
        $this->assertSame(10, $paginator->perPage());
        $this->assertCount(10, $paginator->items());
        $this->assertStringContainsString('status=approved', $paginator->nextPageUrl());
        $this->assertStringContainsString('search=Pelanggan', $paginator->nextPageUrl());

        $secondPage = $this->actingAs($admin)->get(route('admin.reviews', [
            'status' => 'approved',
            'search' => 'Pelanggan',
            'page' => 2,
        ]));

        $secondPage->assertOk()
            ->assertSee('Menampilkan 11&ndash;12 dari 12 ulasan', false)
            ->assertSee('Pelanggan 02')
            ->assertSee('Pelanggan 01')
            ->assertDontSee('Pelanggan 12');

        $this->assertCount(2, $secondPage->viewData('reviews')->items());
    }
}

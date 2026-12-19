<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Message;
use App\Models\Product;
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

    private function product(string $name, string $sku, string $status = 'aktif', int $price = 100000): Product
    {
        return Product::create([
            'name' => $name,
            'sku' => $sku,
            'price' => $price,
            'stock' => 10,
            'status' => $status,
        ]);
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

    public function test_catalog_pagination_shows_ten_products_per_page(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->product(sprintf('Anggrek %02d', $i), sprintf('AGK-%02d', $i));
        }

        $firstPage = $this->actingAs($this->admin())->get(route('admin.dashboard'));

        $firstPage->assertOk()
            ->assertSee('Menampilkan 1&ndash;10 dari 12 anggrek', false)
            ->assertSee('Anggrek 12')
            ->assertDontSee('Anggrek 01');

        $paginator = $firstPage->viewData('orchids');
        $this->assertSame(12, $paginator->total());
        $this->assertSame(10, $paginator->perPage());
        $this->assertSame(1, $paginator->currentPage());
        $this->assertCount(10, $paginator->items());
        $this->assertStringContainsString('catalog_page=2', $paginator->nextPageUrl());
        $this->assertStringContainsString('#katalog-anggrek', $paginator->nextPageUrl());

        $secondPage = $this->actingAs($this->admin())
            ->get(route('admin.dashboard', ['catalog_page' => 2]));

        $secondPage->assertOk()
            ->assertSee('Menampilkan 11&ndash;12 dari 12 anggrek', false)
            ->assertSee('Anggrek 02')
            ->assertSee('Anggrek 01')
            ->assertDontSee('Anggrek 12');

        $secondPaginator = $secondPage->viewData('orchids');
        $this->assertSame(2, $secondPaginator->currentPage());
        $this->assertCount(2, $secondPaginator->items());
    }

    public function test_catalog_search_filters_by_name_or_sku_server_side(): void
    {
        $this->product('Phalaenopsis Putih', 'PH-001');
        $this->product('Dendrobium Kuning', 'DEN-002');

        $admin = $this->admin();

        $byName = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_search' => 'phalaenopsis',
        ]));

        $byName->assertOk()
            ->assertSee('Phalaenopsis Putih')
            ->assertDontSee('Dendrobium Kuning')
            ->assertSee('value="phalaenopsis"', false);
        $this->assertSame(1, $byName->viewData('orchids')->total());
        $this->assertSame('phalaenopsis', $byName->viewData('catalogSearch'));

        $bySku = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_search' => 'DEN-002',
        ]));

        $bySku->assertOk()
            ->assertSee('Dendrobium Kuning')
            ->assertDontSee('Phalaenopsis Putih');
        $this->assertSame(1, $bySku->viewData('orchids')->total());
    }

    public function test_catalog_search_also_matches_price_and_catalog_description(): void
    {
        $hemat = $this->product('Anggrek Hemat', 'AGK-ADM-HEMAT', 'aktif', 45000);
        $this->product('Anggrek Mewah', 'AGK-ADM-MEWAH', 'aktif', 150000);

        Catalog::create([
            'product_id' => $hemat->id,
            'nama_produk' => 'Hemat Spesial',
            'deskripsi' => 'Cocok untuk hadiah ulang tahun.',
        ]);

        $admin = $this->admin();

        $byPrice = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_search' => '45.000',
        ]));
        $byPrice->assertOk()
            ->assertSee('Anggrek Hemat')
            ->assertDontSee('Anggrek Mewah');
        $this->assertSame(1, $byPrice->viewData('orchids')->total());

        $byDescription = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_search' => 'ulang tahun',
        ]));
        $byDescription->assertOk()
            ->assertSee('Anggrek Hemat')
            ->assertDontSee('Anggrek Mewah');
        $this->assertSame(1, $byDescription->viewData('orchids')->total());
    }

    public function test_catalog_status_filter_counts_and_pagination_keep_query_string(): void
    {
        for ($i = 1; $i <= 11; $i++) {
            $this->product(sprintf('Aktif %02d', $i), sprintf('AKT-%02d', $i), 'aktif');
        }
        $this->product('Draf Satu', 'DRAF-01', 'draf');

        $admin = $this->admin();

        $filtered = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_status' => 'draf',
        ]));

        $filtered->assertOk()
            ->assertSee('Draf Satu')
            ->assertDontSee('Aktif 11');
        $this->assertSame(1, $filtered->viewData('orchids')->total());
        $this->assertSame('draf', $filtered->viewData('catalogStatus'));
        $this->assertSame([
            'all' => 12,
            'aktif' => 11,
            'draf' => 1,
        ], $filtered->viewData('catalogCounts'));

        $searchWithStatus = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_status' => 'aktif',
            'catalog_search' => 'Aktif',
        ]));

        $searchWithStatus->assertOk();
        $paginator = $searchWithStatus->viewData('orchids');
        $this->assertSame(11, $paginator->total());
        $this->assertStringContainsString('catalog_status=aktif', $paginator->nextPageUrl());
        $this->assertStringContainsString('catalog_search=Aktif', $paginator->nextPageUrl());

        $invalidStatus = $this->actingAs($admin)->get(route('admin.dashboard', [
            'catalog_status' => 'tidak-dikenal',
        ]));

        $invalidStatus->assertOk();
        $this->assertSame('', $invalidStatus->viewData('catalogStatus'));
        $this->assertSame(12, $invalidStatus->viewData('orchids')->total());
    }

    public function test_dashboard_shows_five_latest_messages_and_real_unread_badge(): void
    {
        foreach (range(1, 7) as $i) {
            Message::create([
                'sender_name' => 'Pengirim ' . $i,
                'sender_contact' => 'pengirim' . $i . '@example.com',
                'body' => 'Pesan ke-' . $i,
                'is_read' => $i <= 2,
            ]);
        }

        $response = $this->actingAs($this->admin())->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('5 baru')
            ->assertSee('Pengirim 7')
            ->assertSee('Pengirim 6')
            ->assertSee('Pengirim 5')
            ->assertSee('Pengirim 4')
            ->assertSee('Pengirim 3')
            ->assertDontSee('Pengirim 2')
            ->assertDontSee('Pengirim 1');

        $recentMessages = collect($response->viewData('recentMessages'));
        $this->assertCount(5, $recentMessages);
        $this->assertSame(
            ['Pengirim 7', 'Pengirim 6', 'Pengirim 5', 'Pengirim 4', 'Pengirim 3'],
            $recentMessages->pluck('sender')->all()
        );
        $this->assertSame([true, true, true, true, true], $recentMessages->pluck('unread')->all());
    }

    public function test_dashboard_shows_empty_state_when_no_messages_exist(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('0 baru')
            ->assertSee('Belum ada pesan masuk.');
    }
}

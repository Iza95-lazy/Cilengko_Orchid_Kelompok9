<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerCatalogFilterTest extends TestCase
{
    use RefreshDatabase;

    private function partner(): User
    {
        return User::factory()->create(['role' => 'partner']);
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Phalaenopsis White',
            'sku' => 'AGK-PARTNER-' . uniqid(),
            'price' => 65000,
            'stock' => 25,
            'status' => 'aktif',
        ], $attributes));
    }

    public function test_partner_catalog_can_filter_ready_stock(): void
    {
        $partner = $this->partner();

        $this->product(['name' => 'Anggrek Tersedia', 'stock' => 10]);
        $this->product(['name' => 'Anggrek Habis', 'stock' => 0]);

        $this->actingAs($partner)
            ->get('/partner-product?filter=ready_stock')
            ->assertOk()
            ->assertSee('Anggrek Tersedia')
            ->assertDontSee('Anggrek Habis');

        $this->actingAs($partner)
            ->get('/partner-product?filter=')
            ->assertOk()
            ->assertSee('Anggrek Tersedia')
            ->assertSee('Anggrek Habis');
    }

    public function test_partner_catalog_can_sort_by_lowest_price(): void
    {
        $partner = $this->partner();

        $this->product(['name' => 'Anggrek Mahal', 'price' => 150000]);
        $this->product(['name' => 'Anggrek Murah', 'price' => 35000]);
        $this->product(['name' => 'Anggrek Sedang', 'price' => 80000]);

        $this->actingAs($partner)
            ->get('/partner-product?sort=harga_terendah')
            ->assertOk()
            ->assertSeeInOrder(['Anggrek Murah', 'Anggrek Sedang', 'Anggrek Mahal']);
    }

    public function test_partner_catalog_can_sort_by_highest_price(): void
    {
        $partner = $this->partner();

        $this->product(['name' => 'Anggrek Mahal', 'price' => 150000]);
        $this->product(['name' => 'Anggrek Murah', 'price' => 35000]);
        $this->product(['name' => 'Anggrek Sedang', 'price' => 80000]);

        $this->actingAs($partner)
            ->get('/partner-product?sort=harga_tertinggi')
            ->assertOk()
            ->assertSeeInOrder(['Anggrek Mahal', 'Anggrek Sedang', 'Anggrek Murah']);
    }

    public function test_partner_catalog_can_combine_search_filter_and_sort(): void
    {
        $partner = $this->partner();

        $this->product(['name' => 'Phalaenopsis Habis', 'price' => 50000, 'stock' => 0]);
        $this->product(['name' => 'Phalaenopsis Mahal', 'price' => 90000, 'stock' => 5]);
        $this->product(['name' => 'Phalaenopsis Murah', 'price' => 70000, 'stock' => 5]);
        $this->product(['name' => 'Dendrobium Tersedia', 'price' => 40000, 'stock' => 5]);

        $this->actingAs($partner)
            ->get('/partner-product?search=Phalaenopsis&filter=ready_stock&sort=harga_terendah')
            ->assertOk()
            ->assertSeeInOrder(['Phalaenopsis Murah', 'Phalaenopsis Mahal'])
            ->assertDontSee('Phalaenopsis Habis')
            ->assertDontSee('Dendrobium Tersedia');
    }

    public function test_partner_catalog_pagination_keeps_filter_query_string(): void
    {
        $partner = $this->partner();

        for ($i = 1; $i <= 14; $i++) {
            $this->product([
                'name' => 'Anggrek Stok ' . $i,
                'price' => 50000 + $i,
                'stock' => 10,
            ]);
        }

        $this->actingAs($partner)
            ->get('/partner-product?filter=ready_stock&sort=harga_terendah')
            ->assertOk()
            ->assertSee('filter=ready_stock', false)
            ->assertSee('sort=harga_terendah', false);
    }

    public function test_partner_catalog_search_supports_sku_price_and_catalog_description(): void
    {
        $partner = $this->partner();

        $alpha = $this->product([
            'name' => 'Anggrek Alpha',
            'sku' => 'AGK-PARTNER-ALPHA',
            'price' => 70000,
            'stock' => 5,
        ]);
        $this->product([
            'name' => 'Anggrek Beta',
            'sku' => 'AGK-PARTNER-BETA',
            'price' => 120000,
            'stock' => 5,
        ]);
        $this->product([
            'name' => 'Anggrek Gamma Nonaktif',
            'sku' => 'AGK-PARTNER-GAMMA',
            'price' => 70000,
            'stock' => 5,
            'status' => 'nonaktif',
        ]);

        Catalog::create([
            'product_id' => $alpha->id,
            'nama_produk' => 'Alpha Spesial',
            'deskripsi' => 'Wangi lembut untuk ruang tamu.',
        ]);

        $queries = [
            'agk-partner-alpha',
            '70.000',
            'Rp 70.000',
            'ruang tamu',
            'di bawah 100rb',
        ];

        foreach ($queries as $search) {
            $response = $this->actingAs($partner)
                ->get('/partner-product?' . http_build_query(['search' => $search]));

            $response->assertOk()
                ->assertSee('Anggrek Alpha')
                ->assertDontSee('Anggrek Beta')
                ->assertDontSee('Anggrek Gamma Nonaktif');

            $this->assertSame(1, $response->viewData('products')->total(), 'Pencarian partner gagal untuk: ' . $search);
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSearchTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Phalaenopsis White',
            'sku' => 'AGK-SEARCH-' . uniqid(),
            'price' => 65000,
            'stock' => 10,
            'status' => 'aktif',
        ], $attributes));
    }

    public function test_home_search_form_submits_to_catalog(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<form action="' . url('/catalog') . '" method="GET" class="hero-search-form">', false)
            ->assertSee('name="search"', false)
            ->assertSee('type="submit" class="search-btn"', false);
    }

    public function test_catalog_filters_products_by_search_keyword(): void
    {
        $this->product(['name' => 'Phalaenopsis White']);
        $this->product(['name' => 'Dendrobium Ungu']);
        $this->product(['name' => 'Phalaenopsis Nonaktif', 'status' => 'nonaktif']);

        $this->get('/catalog?search=Phalaenopsis')
            ->assertOk()
            ->assertSee('Phalaenopsis White')
            ->assertDontSee('Dendrobium Ungu')
            ->assertDontSee('Phalaenopsis Nonaktif');
    }

    public function test_catalog_shows_empty_state_when_search_has_no_match(): void
    {
        $this->product(['name' => 'Phalaenopsis White']);

        $this->get('/catalog?search=Tidak Ada')
            ->assertOk()
            ->assertSee('Tidak ada anggrek yang ditemukan.')
            ->assertDontSee('Phalaenopsis White');
    }

    public function test_catalog_search_matches_sku_case_insensitively(): void
    {
        $this->product(['name' => 'Anggrek SKU Pertama', 'sku' => 'AGK-SKU-777']);
        $this->product(['name' => 'Anggrek SKU Kedua', 'sku' => 'AGK-LAIN-888']);

        $this->get('/catalog?search=agk-sku-777')
            ->assertOk()
            ->assertSee('Anggrek SKU Pertama')
            ->assertDontSee('Anggrek SKU Kedua');
    }

    public function test_catalog_search_matches_catalog_name_and_description(): void
    {
        $alpha = $this->product(['name' => 'Anggrek Koleksi Alpha', 'sku' => 'AGK-CAT-ALPHA']);
        $beta = $this->product(['name' => 'Anggrek Koleksi Beta', 'sku' => 'AGK-CAT-BETA']);

        Catalog::create([
            'product_id' => $alpha->id,
            'nama_produk' => 'Bulan Putih Elegan',
            'deskripsi' => 'Cocok untuk dekorasi pernikahan dengan aroma lembut.',
        ]);

        Catalog::create([
            'product_id' => $beta->id,
            'nama_produk' => 'Ungu Malam',
            'deskripsi' => 'Cocok untuk taman luar ruangan.',
        ]);

        $this->get('/catalog?' . http_build_query(['search' => 'pernikahan']))
            ->assertOk()
            ->assertSee('Anggrek Koleksi Alpha')
            ->assertDontSee('Anggrek Koleksi Beta');

        $this->get('/catalog?' . http_build_query(['search' => 'bulan putih']))
            ->assertOk()
            ->assertSee('Anggrek Koleksi Alpha')
            ->assertDontSee('Anggrek Koleksi Beta');
    }

    public function test_catalog_search_matches_price_in_common_formats(): void
    {
        $this->product(['name' => 'Anggrek Tujuh Puluh', 'price' => 70000]);
        $this->product(['name' => 'Anggrek Sembilan Puluh', 'price' => 90000]);

        $queries = ['70000', '70.000', 'Rp 70.000', 'Rp70.000', '70rb', '70 ribu', '70k', 'harga 70.000'];

        foreach ($queries as $search) {
            $response = $this->get('/catalog?' . http_build_query(['search' => $search]));

            $response->assertOk()
                ->assertSee('Anggrek Tujuh Puluh')
                ->assertDontSee('Anggrek Sembilan Puluh');

            $this->assertSame(1, $response->viewData('products')->total(), 'Pencarian harga gagal untuk: ' . $search);
        }
    }

    public function test_catalog_search_supports_price_range_and_thresholds(): void
    {
        $this->product(['name' => 'Anggrek Hemat', 'price' => 45000]);
        $this->product(['name' => 'Anggrek Tengah', 'price' => 70000]);
        $this->product(['name' => 'Anggrek Premium', 'price' => 120000]);

        $range = $this->get('/catalog?' . http_build_query(['search' => '50rb - 100rb']));
        $range->assertOk()
            ->assertSee('Anggrek Tengah')
            ->assertDontSee('Anggrek Hemat')
            ->assertDontSee('Anggrek Premium');
        $this->assertSame(1, $range->viewData('products')->total());

        $rupiahRange = $this->get('/catalog?' . http_build_query(['search' => 'Rp 45.000 - Rp 50.000']));
        $rupiahRange->assertOk()
            ->assertSee('Anggrek Hemat')
            ->assertDontSee('Anggrek Tengah');
        $this->assertSame(1, $rupiahRange->viewData('products')->total());

        $below = $this->get('/catalog?' . http_build_query(['search' => 'di bawah 50.000']));
        $below->assertOk()
            ->assertSee('Anggrek Hemat')
            ->assertDontSee('Anggrek Tengah')
            ->assertDontSee('Anggrek Premium');
        $this->assertSame(1, $below->viewData('products')->total());

        $above = $this->get('/catalog?' . http_build_query(['search' => 'di atas 100rb']));
        $above->assertOk()
            ->assertSee('Anggrek Premium')
            ->assertDontSee('Anggrek Hemat')
            ->assertDontSee('Anggrek Tengah');
        $this->assertSame(1, $above->viewData('products')->total());

        $between = $this->get('/catalog?' . http_build_query(['search' => 'antara 40rb dan 80rb']));
        $between->assertOk()
            ->assertSee('Anggrek Hemat')
            ->assertSee('Anggrek Tengah')
            ->assertDontSee('Anggrek Premium');
        $this->assertSame(2, $between->viewData('products')->total());
    }

    public function test_catalog_search_combines_multiple_keywords_across_fields(): void
    {
        $this->product(['name' => 'Phalaenopsis Putih', 'sku' => 'AGK-MULTI-A', 'price' => 65000]);
        $this->product(['name' => 'Dendrobium Putih', 'sku' => 'AGK-MULTI-B', 'price' => 65000]);
        $this->product(['name' => 'Phalaenopsis Merah', 'sku' => 'AGK-MULTI-C', 'price' => 90000]);

        $this->get('/catalog?' . http_build_query(['search' => 'phalaenopsis 65000']))
            ->assertOk()
            ->assertSee('Phalaenopsis Putih')
            ->assertDontSee('Dendrobium Putih')
            ->assertDontSee('Phalaenopsis Merah');

        $this->get('/catalog?' . http_build_query(['search' => 'phalaenopsis, putih']))
            ->assertOk()
            ->assertSee('Phalaenopsis Putih')
            ->assertDontSee('Dendrobium Putih')
            ->assertDontSee('Phalaenopsis Merah');
    }

    public function test_catalog_blank_or_non_scalar_search_returns_active_products_only(): void
    {
        $this->product(['name' => 'Anggrek Aktif Uji']);
        $this->product(['name' => 'Anggrek Nonaktif Uji', 'status' => 'nonaktif']);

        $this->get('/catalog?search=%20%20%20')
            ->assertOk()
            ->assertSee('Anggrek Aktif Uji')
            ->assertDontSee('Anggrek Nonaktif Uji');

        $this->get('/catalog?search[]=Phalaenopsis')
            ->assertOk()
            ->assertSee('Anggrek Aktif Uji')
            ->assertDontSee('Anggrek Nonaktif Uji');
    }

    public function test_catalog_can_sort_by_price_and_keep_search_filter(): void
    {
        $this->product(['name' => 'Phalaenopsis Murah', 'price' => 50000]);
        $this->product(['name' => 'Phalaenopsis Mahal', 'price' => 90000]);
        $this->product(['name' => 'Dendrobium Super', 'price' => 30000]);

        $this->get('/catalog?' . http_build_query(['search' => 'Phalaenopsis', 'sort' => 'harga_terendah']))
            ->assertOk()
            ->assertSeeInOrder(['Phalaenopsis Murah', 'Phalaenopsis Mahal'])
            ->assertDontSee('Dendrobium Super');

        $this->get('/catalog?' . http_build_query(['search' => 'Phalaenopsis', 'sort' => 'harga_tertinggi']))
            ->assertOk()
            ->assertSeeInOrder(['Phalaenopsis Mahal', 'Phalaenopsis Murah'])
            ->assertDontSee('Dendrobium Super');
    }

    public function test_catalog_search_treats_like_wildcards_as_literal_characters(): void
    {
        $this->product(['name' => 'Anggrek Diskon 50%', 'sku' => 'AGK-LITERAL-PERSEN']);
        $this->product(['name' => 'Anggrek Diskon 500', 'sku' => 'AGK-LITERAL-ANGKA']);
        $this->product(['name' => 'Anggrek Underscore', 'sku' => 'AGK_UNDER']);
        $this->product(['name' => 'Anggrek Tanpa Underscore', 'sku' => 'AGKXUNDER']);

        $this->get('/catalog?' . http_build_query(['search' => '50%']))
            ->assertOk()
            ->assertSee('Anggrek Diskon 50%')
            ->assertDontSee('Anggrek Diskon 500');

        $this->get('/catalog?' . http_build_query(['search' => 'AGK_UNDER']))
            ->assertOk()
            ->assertSee('Anggrek Underscore')
            ->assertDontSee('Anggrek Tanpa Underscore');
    }

    public function test_catalog_search_treats_sql_injection_payload_as_plain_text(): void
    {
        $this->product(['name' => 'Anggrek Aman']);

        $this->get('/catalog?' . http_build_query(['search' => "' OR 1=1 --"]))
            ->assertOk()
            ->assertSee('Tidak ada anggrek yang ditemukan.')
            ->assertDontSee('Anggrek Aman');
    }
}

<?php

namespace Tests\Feature;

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
}

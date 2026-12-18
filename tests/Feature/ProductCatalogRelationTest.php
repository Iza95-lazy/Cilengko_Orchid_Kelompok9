<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\OrchidProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_seeder_links_each_catalog_to_its_product(): void
    {
        $this->seed(OrchidProductSeeder::class);
        $this->seed(CatalogSeeder::class);

        $product = Product::where('name', 'Phalaenopsis White')->firstOrFail();
        $catalog = Catalog::where('nama_produk', 'Phalaenopsis White')->firstOrFail();

        $this->assertSame($product->id, $catalog->product_id);
        $this->assertNotNull($product->catalog);
        $this->assertSame($catalog->id_produk, $product->catalog->id_produk);
        $this->assertDatabaseMissing('catalog', ['product_id' => null]);
    }

    public function test_catalog_relation_survives_product_rename(): void
    {
        $product = Product::create([
            'name' => 'Phalaenopsis White',
            'sku' => 'AGK-REL-001',
            'price' => 65000,
            'stock' => 25,
            'status' => 'aktif',
        ]);

        $catalog = Catalog::create([
            'product_id' => $product->id,
            'nama_produk' => 'Phalaenopsis White',
            'deskripsi' => 'Deskripsi katalog tetap terhubung setelah nama produk diubah.',
            'gambar' => 'anggrek-putih.png',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->put(route('admin.product.update', $product->id), [
                'name' => 'Phalaenopsis Baru',
                'sku' => $product->sku,
                'price' => $product->price,
                'stock' => $product->stock,
                'status' => $product->status,
            ])
            ->assertRedirect(route('admin.dashboard'));

        $product->refresh();

        $this->assertSame('Phalaenopsis Baru', $product->name);
        $this->assertNotNull($product->catalog);
        $this->assertSame($catalog->id_produk, $product->catalog->id_produk);

        $this->get(route('catalog.detail', $product->id))
            ->assertOk()
            ->assertSee('Phalaenopsis Baru')
            ->assertSee('Deskripsi katalog tetap terhubung setelah nama produk diubah.');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\OrchidProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrchidProductSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_can_be_run_multiple_times_without_duplicates(): void
    {
        $this->seed(OrchidProductSeeder::class);
        $this->seed(OrchidProductSeeder::class);

        $this->assertDatabaseCount('products', 15);
        $this->assertSame(15, Product::where('status', 'aktif')->count());
    }

    public function test_seeder_updates_existing_product_with_same_sku(): void
    {
        Product::create([
            'name' => 'Nama Lama',
            'sku' => 'AGK-DEN-001',
            'price' => 1000,
            'stock' => 1,
            'status' => 'draf',
        ]);

        $this->seed(OrchidProductSeeder::class);

        $product = Product::where('sku', 'AGK-DEN-001')->firstOrFail();

        $this->assertSame('Dendrobium Sonia', $product->name);
        $this->assertSame(35000, (int) $product->price);
        $this->assertSame(80, (int) $product->stock);
        $this->assertSame('aktif', $product->status);
        $this->assertDatabaseCount('products', 15);
    }
}

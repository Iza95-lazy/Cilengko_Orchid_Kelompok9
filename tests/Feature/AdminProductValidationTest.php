<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductValidationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_cannot_create_product_with_negative_price_and_stock(): void
    {
        $response = $this->actingAs($this->admin())
            ->from(route('admin.product.create'))
            ->post(route('admin.product.store'), [
                'name' => 'Anggrek Negatif',
                'sku' => 'AGK-NEG-001',
                'price' => -50000,
                'stock' => -10,
                'status' => 'aktif',
            ]);

        $response->assertRedirect(route('admin.product.create'));
        $response->assertSessionHasErrors(['price', 'stock']);
        $this->assertDatabaseMissing('products', ['sku' => 'AGK-NEG-001']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_cannot_update_product_with_negative_price_and_stock(): void
    {
        $product = Product::create([
            'name' => 'Phalaenopsis White',
            'sku' => 'AGK-VAL-001',
            'price' => 65000,
            'stock' => 25,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($this->admin())
            ->from(route('admin.product.edit', $product->id))
            ->put(route('admin.product.update', $product->id), [
                'name' => 'Phalaenopsis White',
                'sku' => $product->sku,
                'price' => -1000,
                'stock' => -5,
                'status' => 'aktif',
            ]);

        $response->assertRedirect(route('admin.product.edit', $product->id));
        $response->assertSessionHasErrors(['price', 'stock']);
        $this->assertSame(65000, $product->fresh()->price);
        $this->assertSame(25, $product->fresh()->stock);
    }

    public function test_admin_can_save_product_with_zero_price_and_stock(): void
    {
        $response = $this->actingAs($this->admin())
            ->from(route('admin.product.create'))
            ->post(route('admin.product.store'), [
                'name' => 'Anggrek Gratis',
                'sku' => 'AGK-ZERO-001',
                'price' => 0,
                'stock' => 0,
                'status' => 'draf',
            ]);

        $response->assertRedirect(route('admin.product.create'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'sku' => 'AGK-ZERO-001',
            'price' => 0,
            'stock' => 0,
        ]);
    }
}

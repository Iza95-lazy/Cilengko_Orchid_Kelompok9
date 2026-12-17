<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockDecrementTest extends TestCase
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
            'sku' => 'AGK-TEST-' . uniqid(),
            'price' => 65000,
            'stock' => 50,
            'status' => 'aktif',
        ], $attributes));
    }

    private function cartFor(Product $product, int $quantity = 20): array
    {
        return [
            $product->id => [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'sku' => $product->sku,
            ],
        ];
    }

    private function checkoutPayload(): array
    {
        return [
            'business_name' => 'Toko Bunga Partner',
            'contact_person' => 'Partner',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Anggrek No. 9',
            'city' => 'Bandung',
            'postal_code' => '40115',
            'payment_method' => 'BCA Virtual Account',
        ];
    }

    public function test_payment_decrements_stock_when_order_is_created(): void
    {
        $partner = $this->partner();
        $product = $this->product(['stock' => 50]);

        $response = $this->actingAs($partner)
            ->withSession(['cart' => $this->cartFor($product, 20)])
            ->get(route('payment', $this->checkoutPayload()));

        $response->assertOk()->assertViewIs('partner.payment');
        $this->assertSame(30, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseHas('orders', [
            'user_id' => $partner->id,
            'total_pots' => 20,
        ]);
        $this->assertSame(20, OrderItem::first()->quantity);
    }

    public function test_payment_rejects_order_when_stock_is_insufficient(): void
    {
        $partner = $this->partner();
        $product = $this->product(['stock' => 10]);

        $response = $this->actingAs($partner)
            ->withSession(['cart' => $this->cartFor($product, 20)])
            ->from(route('checkout'))
            ->get(route('payment', $this->checkoutPayload()));

        $response->assertRedirect(route('checkout'));
        $response->assertSessionHas('error');
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_revisiting_payment_does_not_decrement_stock_again(): void
    {
        $partner = $this->partner();
        $product = $this->product(['stock' => 50]);
        $cart = $this->cartFor($product, 20);

        $this->actingAs($partner)
            ->withSession(['cart' => $cart])
            ->get(route('payment', $this->checkoutPayload()));

        $order = Order::firstOrFail();
        $this->assertSame(30, $product->fresh()->stock);

        $this->actingAs($partner)
            ->withSession(['cart' => $cart])
            ->get(route('payment', array_merge($this->checkoutPayload(), [
                'order_code' => $order->order_code,
            ])));

        $this->assertSame(30, $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
    }

    public function test_buy_now_rejects_quantity_above_stock(): void
    {
        $partner = $this->partner();
        $product = $this->product(['stock' => 10]);

        $response = $this->actingAs($partner)
            ->from(route('partner.product.detail', $product->id))
            ->post(route('checkout.buy-now', $product->id), ['qty' => 20]);

        $response->assertRedirect(route('partner.product.detail', $product->id));
        $response->assertSessionHas('error');
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertNull(session('cart'));
    }

    public function test_cart_store_rejects_quantity_above_stock(): void
    {
        $partner = $this->partner();
        $product = $this->product(['stock' => 10]);

        $response = $this->actingAs($partner)
            ->from(route('partner.product.detail', $product->id))
            ->post(route('cart.store', $product->id));

        $response->assertRedirect(route('partner.product.detail', $product->id));
        $response->assertSessionHas('error');
        $this->assertSame([], session('cart', []));
    }
}

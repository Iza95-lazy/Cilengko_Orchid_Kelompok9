<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartPersistenceTest extends TestCase
{
    use RefreshDatabase;

    private function partner(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'partner'], $attributes));
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Phalaenopsis White',
            'sku' => 'AGK-CART-' . uniqid(),
            'price' => 65000,
            'stock' => 100,
            'status' => 'aktif',
        ], $attributes));
    }

    public function test_cart_persists_in_database_after_session_is_cleared(): void
    {
        $partner = $this->partner();
        $product = $this->product(['name' => 'Anggrek Persisten']);

        $this->actingAs($partner)
            ->post(route('cart.store', $product->id))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $partner->id,
            'product_id' => $product->id,
            'quantity' => 20,
        ]);

        $this->flushSession();

        $this->actingAs($partner)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Anggrek Persisten')
            ->assertSee('Rp1.300.000');
    }

    public function test_adding_same_product_twice_increments_persisted_quantity(): void
    {
        $partner = $this->partner();
        $product = $this->product();

        $this->actingAs($partner)->post(route('cart.store', $product->id));
        $this->actingAs($partner)->post(route('cart.store', $product->id));

        $this->assertSame(40, CartItem::where('user_id', $partner->id)->where('product_id', $product->id)->value('quantity'));
    }

    public function test_cart_quantity_update_is_persisted_and_validated(): void
    {
        $partner = $this->partner();
        $product = $this->product(['stock' => 45]);

        $this->actingAs($partner)->post(route('cart.store', $product->id));

        $this->actingAs($partner)
            ->patchJson(route('cart.update', $product->id), ['quantity' => 30])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $partner->id,
            'product_id' => $product->id,
            'quantity' => 30,
        ]);

        $this->actingAs($partner)
            ->patchJson(route('cart.update', $product->id), ['quantity' => 10])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->actingAs($partner)
            ->patchJson(route('cart.update', $product->id), ['quantity' => 50])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertSame(30, CartItem::where('user_id', $partner->id)->where('product_id', $product->id)->value('quantity'));
    }

    public function test_cart_remove_deletes_persisted_item(): void
    {
        $partner = $this->partner();
        $product = $this->product(['name' => 'Anggrek Dihapus']);

        $this->actingAs($partner)->post(route('cart.store', $product->id));

        $this->actingAs($partner)
            ->delete(route('cart.destroy', $product->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $partner->id,
            'product_id' => $product->id,
        ]);

        $this->actingAs($partner)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertDontSee('Anggrek Dihapus')
            ->assertSee('Keranjang Anda masih kosong.');
    }

    public function test_cart_is_scoped_to_the_authenticated_partner(): void
    {
        $partnerA = $this->partner(['email' => 'partner-a@example.com']);
        $partnerB = $this->partner(['email' => 'partner-b@example.com']);
        $product = $this->product(['name' => 'Anggrek Milik A']);

        $this->actingAs($partnerA)->post(route('cart.store', $product->id));

        $this->actingAs($partnerB)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertDontSee('Anggrek Milik A')
            ->assertSee('Keranjang Anda masih kosong.');

        $this->actingAs($partnerB)
            ->patchJson(route('cart.update', $product->id), ['quantity' => 30])
            ->assertNotFound();

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $partnerA->id,
            'product_id' => $product->id,
            'quantity' => 20,
        ]);
    }

    public function test_payment_uses_persisted_cart_and_paid_status_removes_it(): void
    {
        $partner = $this->partner();
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->product(['stock' => 50]);

        $this->actingAs($partner)->post(route('cart.store', $product->id));

        $this->flushSession();
        $response = $this->actingAs($partner)
            ->post(route('payment'), [
                'business_name' => 'Toko Bunga Partner',
                'contact_person' => 'Partner',
                'whatsapp' => '081234567890',
                'address' => 'Jl. Anggrek No. 9',
                'city' => 'Bandung',
                'postal_code' => '40115',
                'payment_method' => 'BCA Virtual Account',
            ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('payment.show', ['order_code' => $order->order_code]));

        $this->actingAs($partner)
            ->get(route('payment.show', ['order_code' => $order->order_code]))
            ->assertOk()
            ->assertViewIs('partner.payment');

        $this->assertSame(30, $product->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 20,
        ]);

        $this->actingAs($admin)->patch(route('admin.orders.validate', $order->id));

        $this->actingAs($partner)
            ->get(route('payment.status', $order->order_code))
            ->assertRedirect(route('partner.order.detail', $order->id));

        $this->assertDatabaseMissing('cart_items', [
            'user_id' => $partner->id,
            'product_id' => $product->id,
        ]);
    }
}

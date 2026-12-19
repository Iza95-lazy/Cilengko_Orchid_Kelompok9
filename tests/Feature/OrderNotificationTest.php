<?php

namespace Tests\Feature;

use App\Mail\OrderStatusMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function partner(): User
    {
        return User::factory()->create([
            'role' => 'partner',
            'email' => 'partner@example.com',
        ]);
    }

    private function orderFor(User $user, array $attributes = []): Order
    {
        $order = Order::create(array_merge([
            'user_id' => $user->id,
            'order_code' => 'CO-TEST-' . uniqid(),
            'business_name' => 'Toko Bunga Partner',
            'contact_person' => 'Partner',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Anggrek No. 9',
            'city' => 'Bandung',
            'postal_code' => '40115',
            'payment_method' => 'BCA Virtual Account',
            'subtotal' => 1300000,
            'shipping_cost' => 250000,
            'total' => 1550000,
            'total_pots' => 20,
            'payment_status' => 'pending',
            'order_status' => 'pending',
        ], $attributes));

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => null,
            'product_name' => 'Phalaenopsis White',
            'price' => 65000,
            'quantity' => 20,
        ]);

        return $order;
    }

    public function test_creating_order_sends_order_created_email(): void
    {
        Mail::fake();

        $partner = $this->partner();
        $product = Product::create([
            'name' => 'Phalaenopsis White',
            'sku' => 'AGK-MAIL-001',
            'price' => 65000,
            'stock' => 50,
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($partner)
            ->withSession([
                'cart' => [
                    $product->id => [
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => 20,
                        'sku' => $product->sku,
                    ],
                ],
            ])
            ->post(route('payment'), [
                'business_name' => 'Toko Bunga Partner',
                'contact_person' => 'Partner',
                'whatsapp' => '081234567890',
                'address' => 'Jl. Anggrek No. 9',
                'city' => 'Bandung',
                'postal_code' => '40115',
                'payment_method' => 'BCA Virtual Account',
            ]);

        $response->assertRedirect();
        $order = Order::firstOrFail();

        Mail::assertSent(OrderStatusMail::class, function (OrderStatusMail $mail) use ($order, $partner) {
            return $mail->hasTo($partner->email)
                && $mail->event === 'created'
                && $mail->order->is($order);
        });
    }

    public function test_payment_validation_sends_email_once(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $partner = $this->partner();
        $order = $this->orderFor($partner);

        $this->actingAs($admin)
            ->from(route('admin.order.detail', $order->id))
            ->patch(route('admin.orders.validate', $order->id))
            ->assertRedirect(route('admin.order.detail', $order->id));

        Mail::assertSent(OrderStatusMail::class, function (OrderStatusMail $mail) use ($order, $partner) {
            return $mail->hasTo($partner->email)
                && $mail->event === 'paid'
                && $mail->order->is($order);
        });

        // Klik validasi kedua kali tidak boleh mengirim email lagi.
        $this->actingAs($admin)
            ->patch(route('admin.orders.validate', $order->id));

        Mail::assertSentCount(1);
    }

    public function test_shipping_update_sends_email_only_when_status_changes(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $partner = $this->partner();
        $order = $this->orderFor($partner, ['payment_status' => 'paid']);

        $this->actingAs($admin)
            ->from(route('admin.order.detail', $order->id))
            ->patch(route('admin.orders.shipping', $order->id), ['order_status' => 'shipped'])
            ->assertRedirect(route('admin.order.detail', $order->id));

        Mail::assertSent(OrderStatusMail::class, function (OrderStatusMail $mail) use ($order, $partner) {
            return $mail->hasTo($partner->email)
                && $mail->event === 'shipping'
                && $mail->headline() === 'Pesanan Sedang Dikirim'
                && $mail->order->is($order);
        });

        // Update ke status yang sama tidak mengirim email lagi.
        $this->actingAs($admin)
            ->patch(route('admin.orders.shipping', $order->id), ['order_status' => 'shipped']);

        Mail::assertSentCount(1);

        $this->actingAs($admin)
            ->patch(route('admin.orders.shipping', $order->id), ['order_status' => 'delivered']);

        Mail::assertSent(OrderStatusMail::class, function (OrderStatusMail $mail) {
            return $mail->event === 'shipping'
                && $mail->headline() === 'Pesanan Telah Diterima';
        });
    }

    public function test_order_status_mail_renders_order_details(): void
    {
        $partner = $this->partner();
        $order = $this->orderFor($partner);

        $html = (new OrderStatusMail($order, 'paid'))->render();

        $this->assertStringContainsString('Pembayaran Dikonfirmasi', $html);
        $this->assertStringContainsString($order->order_code, $html);
        $this->assertStringContainsString('Phalaenopsis White', $html);
        $this->assertStringContainsString('Rp1.550.000', $html);
    }
}

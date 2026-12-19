<?php

namespace Tests\Feature;

use App\Mail\OrderStatusMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderTrackingSyncTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function partner(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'partner',
            'email' => 'partner-tracking@example.com',
        ], $attributes));
    }

    private function orderFor(User $user, array $attributes = []): Order
    {
        return Order::create(array_merge([
            'user_id' => $user->id,
            'order_code' => 'CO-TRACK-' . uniqid(),
            'business_name' => 'Toko Anggrek Partner',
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
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ], $attributes));
    }

    private function trackingPayload(array $overrides = []): array
    {
        return array_merge([
            'courier' => 'JNE',
            'tracking_number' => 'JNE123456789',
            'status' => 'terkirim',
            'location' => 'Bandung',
            'note' => 'Paket diterima penerima.',
        ], $overrides);
    }

    public function test_terkirim_tracking_marks_order_delivered_sends_email_and_blocks_partner_cancel(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $partner = $this->partner();
        $order = $this->orderFor($partner, [
            'order_code' => 'CO-TRACK-DELIVERED',
            'payment_status' => 'paid',
            'order_status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.orders.tracking.update', $order), $this->trackingPayload())
            ->assertRedirect(route('admin.orders.tracking', $order))
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('delivered', $order->order_status);
        $this->assertSame('JNE', $order->courier);
        $this->assertSame('JNE123456789', $order->tracking_number);
        $this->assertNotNull($order->shipped_at);
        $this->assertNotNull($order->delivered_at);
        $this->assertDatabaseHas('order_tracking_events', [
            'order_id' => $order->id,
            'status' => 'terkirim',
            'location' => 'Bandung',
        ]);

        Mail::assertSent(OrderStatusMail::class, function (OrderStatusMail $mail) use ($order, $partner) {
            return $mail->event === 'shipping'
                && $mail->order->is($order)
                && $mail->headline() === 'Pesanan Telah Diterima'
                && $mail->hasTo($partner->email);
        });
        Mail::assertSent(OrderStatusMail::class, 1);

        // Pesanan yang sudah terkirim tidak boleh diajukan pembatalan oleh partner.
        $this->actingAs($partner)
            ->from(route('partner.order.detail', $order->id))
            ->post(route('partner.order.cancel', $order->id), [
                'cancel_reason' => 'Ingin membatalkan pesanan.',
            ])
            ->assertRedirect(route('partner.order.detail', $order->id))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame('delivered', $order->order_status);
        $this->assertNull($order->cancel_requested_at);
        $this->assertNull($order->cancel_reason);
    }

    public function test_tracking_progress_syncs_order_status_and_never_downgrades_delivered_order(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $partner = $this->partner();
        $order = $this->orderFor($partner, [
            'order_code' => 'CO-TRACK-PROGRESS',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.tracking', $order))
            ->assertOk();

        // Diserahkan ke kurir -> status pesanan menjadi shipped dan email terkirim.
        $this->actingAs($admin)
            ->put(route('admin.orders.tracking.update', $order), $this->trackingPayload([
                'status' => 'diserahkan_kurir',
                'location' => 'Gudang Purwokerto',
                'note' => null,
            ]))
            ->assertRedirect(route('admin.orders.tracking', $order));

        $order->refresh();
        $this->assertSame('shipped', $order->order_status);
        $this->assertNotNull($order->shipped_at);
        $this->assertNull($order->delivered_at);
        Mail::assertSent(OrderStatusMail::class, 1);

        // Status masih dalam pengiriman, order_status tetap shipped dan tidak kirim email ulang.
        $this->actingAs($admin)
            ->put(route('admin.orders.tracking.update', $order), $this->trackingPayload([
                'status' => 'dalam_perjalanan',
                'location' => 'Tol Cipali',
                'note' => null,
            ]))
            ->assertRedirect(route('admin.orders.tracking', $order));

        $order->refresh();
        $this->assertSame('shipped', $order->order_status);
        $this->assertNull($order->delivered_at);
        Mail::assertSent(OrderStatusMail::class, 1);

        // Terkirim -> order_status menjadi delivered dan email pengiriman dikirim.
        $this->actingAs($admin)
            ->put(route('admin.orders.tracking.update', $order), $this->trackingPayload([
                'status' => 'terkirim',
            ]))
            ->assertRedirect(route('admin.orders.tracking', $order));

        $order->refresh();
        $this->assertSame('delivered', $order->order_status);
        $this->assertNotNull($order->delivered_at);
        Mail::assertSent(OrderStatusMail::class, 2);

        // Event tracking lama tidak boleh menurunkan status yang sudah delivered.
        $this->actingAs($admin)
            ->put(route('admin.orders.tracking.update', $order), $this->trackingPayload([
                'status' => 'dikemas',
            ]))
            ->assertRedirect(route('admin.orders.tracking', $order));

        $order->refresh();
        $this->assertSame('delivered', $order->order_status);
        $this->assertNotNull($order->delivered_at);
        Mail::assertSent(OrderStatusMail::class, 2);
        $this->assertSame(4, $order->trackingEvents()->count());
    }

    public function test_tracking_cannot_be_opened_or_updated_for_unpaid_or_cancelled_orders(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $partner = $this->partner();

        $orders = [
            $this->orderFor($partner, [
                'order_code' => 'CO-TRACK-UNPAID',
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]),
            $this->orderFor($partner, [
                'order_code' => 'CO-TRACK-VERIFY',
                'payment_status' => 'pending_verification',
                'order_status' => 'pending',
            ]),
            $this->orderFor($partner, [
                'order_code' => 'CO-TRACK-FAILED',
                'payment_status' => 'failed',
                'order_status' => 'pending',
            ]),
            $this->orderFor($partner, [
                'order_code' => 'CO-TRACK-CANCELLED',
                'payment_status' => 'cancelled',
                'order_status' => 'cancelled',
            ]),
            $this->orderFor($partner, [
                'order_code' => 'CO-TRACK-REFUNDED',
                'payment_status' => 'refunded',
                'order_status' => 'cancelled',
            ]),
        ];

        foreach ($orders as $order) {
            $this->actingAs($admin)
                ->get(route('admin.orders.tracking', $order))
                ->assertRedirect(route('admin.order.detail', $order->id))
                ->assertSessionHas('error');

            $this->actingAs($admin)
                ->put(route('admin.orders.tracking.update', $order), $this->trackingPayload())
                ->assertRedirect(route('admin.order.detail', $order->id))
                ->assertSessionHas('error');

            $order->refresh();
            $this->assertNull($order->courier);
            $this->assertNull($order->tracking_number);
            $this->assertNull($order->shipped_at);
            $this->assertNull($order->delivered_at);
        }

        $this->assertDatabaseCount('order_tracking_events', 0);
        Mail::assertNothingSent();
    }
}

<?php

namespace Tests\Feature;

use App\Mail\OrderStatusMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function partner(): User
    {
        return User::factory()->create([
            'role' => 'partner',
            'email' => 'partner-order@example.com',
        ]);
    }

    private function orderFor(User $user, array $attributes = [], ?string $productName = null): Order
    {
        $order = Order::create(array_merge([
            'user_id' => $user->id,
            'order_code' => 'CO-ORD-' . uniqid(),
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

        if ($productName !== null) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => null,
                'product_name' => $productName,
                'price' => 65000,
                'quantity' => 20,
            ]);
        }

        return $order;
    }

    public function test_admin_orders_paginate_fifteen_per_page_and_keep_query_string(): void
    {
        $admin = $this->admin();
        $partner = $this->partner();

        for ($i = 1; $i <= 17; $i++) {
            $this->orderFor($partner, [
                'order_code' => sprintf('CO-PAGE-%02d', $i),
                'payment_status' => 'paid',
                'order_status' => 'pending',
            ]);
        }

        $firstPage = $this->actingAs($admin)->get(route('admin.orders', [
            'payment_status' => 'paid',
        ]));

        $firstPage->assertOk()
            ->assertSee('Menampilkan 1&ndash;15 dari 17 pesanan', false)
            ->assertSee('CO-PAGE-17')
            ->assertDontSee('CO-PAGE-01');

        $paginator = $firstPage->viewData('orders');
        $this->assertSame(17, $paginator->total());
        $this->assertSame(15, $paginator->perPage());
        $this->assertSame(1, $paginator->currentPage());
        $this->assertCount(15, $paginator->items());
        $this->assertStringContainsString('payment_status=paid', $paginator->nextPageUrl());

        $secondPage = $this->actingAs($admin)->get(route('admin.orders', [
            'payment_status' => 'paid',
            'page' => 2,
        ]));

        $secondPage->assertOk()
            ->assertSee('Menampilkan 16&ndash;17 dari 17 pesanan', false)
            ->assertSee('CO-PAGE-02')
            ->assertSee('CO-PAGE-01')
            ->assertDontSee('CO-PAGE-17');

        $secondPaginator = $secondPage->viewData('orders');
        $this->assertSame(2, $secondPaginator->currentPage());
        $this->assertCount(2, $secondPaginator->items());
    }

    public function test_admin_can_search_orders_by_code_business_contact_whatsapp_and_product(): void
    {
        $admin = $this->admin();
        $partner = $this->partner();

        $this->orderFor($partner, [
            'order_code' => 'CO-AAA-111',
            'business_name' => 'Toko Melati',
            'contact_person' => 'Sari',
            'whatsapp' => '081111111111',
        ], 'Phalaenopsis White');

        $this->orderFor($partner, [
            'order_code' => 'CO-BBB-222',
            'business_name' => 'Kebun Anggrek',
            'contact_person' => 'Budi',
            'whatsapp' => '082222222222',
        ], 'Dendrobium Kuning');

        $cases = [
            'AAA' => 'CO-AAA-111',
            'Kebun Anggrek' => 'CO-BBB-222',
            'Sari' => 'CO-AAA-111',
            '082222222222' => 'CO-BBB-222',
            'phalaenopsis' => 'CO-AAA-111',
        ];

        foreach ($cases as $search => $expectedCode) {
            $response = $this->actingAs($admin)->get(route('admin.orders', [
                'search' => $search,
            ]));

            $response->assertOk()
                ->assertSee($expectedCode)
                ->assertSee('value="' . $search . '"', false);

            $this->assertSame(1, $response->viewData('orders')->total(), 'Pencarian gagal: ' . $search);
            $this->assertSame($search, $response->viewData('search'));
        }
    }

    public function test_admin_can_filter_orders_by_payment_and_shipping_status(): void
    {
        $admin = $this->admin();
        $partner = $this->partner();

        $this->orderFor($partner, ['order_code' => 'CO-1', 'payment_status' => 'pending', 'order_status' => 'pending']);
        $this->orderFor($partner, ['order_code' => 'CO-2', 'payment_status' => 'paid', 'order_status' => 'pending']);
        $this->orderFor($partner, ['order_code' => 'CO-3', 'payment_status' => 'paid', 'order_status' => 'shipped']);
        $this->orderFor($partner, ['order_code' => 'CO-4', 'payment_status' => 'paid', 'order_status' => 'delivered']);
        $this->orderFor($partner, ['order_code' => 'CO-5', 'payment_status' => 'refunded', 'order_status' => 'cancelled']);
        $this->orderFor($partner, ['order_code' => 'CO-6', 'payment_status' => 'pending_verification', 'order_status' => 'menunggu_validasi']);
        $this->orderFor($partner, ['order_code' => 'CO-7', 'payment_status' => 'failed', 'order_status' => 'pending']);

        $paid = $this->actingAs($admin)->get(route('admin.orders', ['payment_status' => 'paid']));
        $paid->assertOk();
        $this->assertSame(3, $paid->viewData('orders')->total());

        $pending = $this->actingAs($admin)->get(route('admin.orders', ['payment_status' => 'pending']));
        $pending->assertOk();
        $this->assertSame(2, $pending->viewData('orders')->total());

        $pendingShipping = $this->actingAs($admin)->get(route('admin.orders', ['order_status' => 'pending']));
        $pendingShipping->assertOk();
        $this->assertSame(4, $pendingShipping->viewData('orders')->total());

        $cancelled = $this->actingAs($admin)->get(route('admin.orders', ['order_status' => 'cancelled']));
        $cancelled->assertOk()
            ->assertSee('CO-5')
            ->assertSee('Dikembalikan')
            ->assertSee('Dibatalkan');
        $this->assertSame(1, $cancelled->viewData('orders')->total());

        $combined = $this->actingAs($admin)->get(route('admin.orders', [
            'payment_status' => 'paid',
            'order_status' => 'delivered',
        ]));
        $combined->assertOk()->assertSee('CO-4');
        $this->assertSame(1, $combined->viewData('orders')->total());

        $invalid = $this->actingAs($admin)->get(route('admin.orders', [
            'payment_status' => 'tidak-ada',
            'order_status' => 'tidak-ada',
        ]));
        $invalid->assertOk();
        $this->assertSame('', $invalid->viewData('paymentStatus'));
        $this->assertSame('', $invalid->viewData('orderStatus'));
        $this->assertSame(7, $invalid->viewData('orders')->total());
    }

    public function test_validate_payment_only_succeeds_for_pending_orders(): void
    {
        Mail::fake();

        $admin = $this->admin();
        $partner = $this->partner();

        $paidOrder = $this->orderFor($partner, ['order_code' => 'CO-PAID', 'payment_status' => 'paid']);
        $refundedOrder = $this->orderFor($partner, [
            'order_code' => 'CO-REFUND',
            'payment_status' => 'refunded',
            'order_status' => 'cancelled',
        ]);
        $failedOrder = $this->orderFor($partner, ['order_code' => 'CO-FAILED', 'payment_status' => 'failed']);
        $pendingOrder = $this->orderFor($partner, ['order_code' => 'CO-PENDING', 'payment_status' => 'pending']);
        $legacyPendingOrder = $this->orderFor($partner, [
            'order_code' => 'CO-LEGACY',
            'payment_status' => 'pending_verification',
        ]);

        foreach ([$paidOrder, $refundedOrder, $failedOrder] as $order) {
            $originalStatus = $order->payment_status;

            $this->actingAs($admin)
                ->from(route('admin.order.detail', $order->id))
                ->patch(route('admin.orders.validate', $order->id))
                ->assertRedirect(route('admin.order.detail', $order->id))
                ->assertSessionHas('error');

            $this->assertSame($originalStatus, $order->fresh()->payment_status);
        }

        Mail::assertNothingSent();

        $this->actingAs($admin)
            ->from(route('admin.order.detail', $pendingOrder->id))
            ->patch(route('admin.orders.validate', $pendingOrder->id))
            ->assertRedirect(route('admin.order.detail', $pendingOrder->id))
            ->assertSessionHas('success');

        $this->assertSame('paid', $pendingOrder->fresh()->payment_status);
        Mail::assertSent(OrderStatusMail::class, 1);

        // Klik kedua pada order yang sudah lunas harus mengembalikan error, bukan sukses.
        $this->actingAs($admin)
            ->from(route('admin.order.detail', $pendingOrder->id))
            ->patch(route('admin.orders.validate', $pendingOrder->id))
            ->assertRedirect(route('admin.order.detail', $pendingOrder->id))
            ->assertSessionHas('error')
            ->assertSessionMissing('success');

        $this->assertSame('paid', $pendingOrder->fresh()->payment_status);
        Mail::assertSent(OrderStatusMail::class, 1);

        $this->actingAs($admin)
            ->from(route('admin.order.detail', $legacyPendingOrder->id))
            ->patch(route('admin.orders.validate', $legacyPendingOrder->id))
            ->assertRedirect(route('admin.order.detail', $legacyPendingOrder->id))
            ->assertSessionHas('success');

        $this->assertSame('paid', $legacyPendingOrder->fresh()->payment_status);
        Mail::assertSent(OrderStatusMail::class, 2);
    }

    public function test_order_detail_hides_validate_button_for_non_pending_payment(): void
    {
        $admin = $this->admin();
        $partner = $this->partner();

        $refundedOrder = $this->orderFor($partner, [
            'order_code' => 'CO-REFUND-VIEW',
            'payment_status' => 'refunded',
            'order_status' => 'cancelled',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.order.detail', $refundedOrder->id))
            ->assertOk()
            ->assertSee('Dana Dikembalikan')
            ->assertDontSee(route('admin.orders.validate', $refundedOrder->id));
    }
}

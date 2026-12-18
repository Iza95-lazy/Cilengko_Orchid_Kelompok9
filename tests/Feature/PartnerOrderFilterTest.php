<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerOrderFilterTest extends TestCase
{
    use RefreshDatabase;

    private function partner(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role' => 'partner'], $attributes));
    }

    private function orderFor(User $user, array $attributes = [], array $item = []): Order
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

        $productName = $item['product_name'] ?? 'Phalaenopsis White';

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['product_id'] ?? null,
            'product_name' => $productName,
            'price' => $item['price'] ?? 65000,
            'quantity' => $item['quantity'] ?? 20,
        ]);

        return $order;
    }

    public function test_partner_can_search_orders_by_code_and_product_name(): void
    {
        $partner = $this->partner();
        $otherPartner = $this->partner(['email' => 'other-partner@example.com']);

        $this->orderFor($partner, ['order_code' => 'CO-SEARCH-ALPHA'], ['product_name' => 'Phalaenopsis White']);
        $this->orderFor($partner, ['order_code' => 'CO-OTHER-BETA'], ['product_name' => 'Dendrobium Sonia']);
        $this->orderFor($otherPartner, ['order_code' => 'CO-SEARCH-MILIK-ORANG-LAIN'], ['product_name' => 'Phalaenopsis White']);

        $this->actingAs($partner)
            ->get(route('partner.orders', ['search' => 'ALPHA']))
            ->assertOk()
            ->assertSee('CO-SEARCH-ALPHA')
            ->assertDontSee('CO-OTHER-BETA')
            ->assertDontSee('CO-SEARCH-MILIK-ORANG-LAIN');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['search' => 'Dendrobium']))
            ->assertOk()
            ->assertSee('CO-OTHER-BETA')
            ->assertDontSee('CO-SEARCH-ALPHA');
    }

    public function test_partner_can_filter_orders_by_status(): void
    {
        $partner = $this->partner();

        $this->orderFor($partner, ['order_code' => 'CO-PENDING', 'payment_status' => 'pending', 'order_status' => 'pending']);
        $this->orderFor($partner, ['order_code' => 'CO-PROCESSING', 'payment_status' => 'paid', 'order_status' => 'pending']);
        $this->orderFor($partner, ['order_code' => 'CO-SHIPPED', 'payment_status' => 'paid', 'order_status' => 'shipped']);
        $this->orderFor($partner, ['order_code' => 'CO-DELIVERED', 'payment_status' => 'paid', 'order_status' => 'delivered']);
        $this->orderFor($partner, ['order_code' => 'CO-CANCELLED', 'payment_status' => 'cancelled', 'order_status' => 'cancelled']);

        $this->actingAs($partner)
            ->get(route('partner.orders', ['status' => 'pending_payment']))
            ->assertOk()
            ->assertSee('CO-PENDING')
            ->assertDontSee('CO-PROCESSING')
            ->assertDontSee('CO-SHIPPED')
            ->assertDontSee('CO-CANCELLED');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['status' => 'paid']))
            ->assertOk()
            ->assertSee('CO-PROCESSING')
            ->assertSee('CO-SHIPPED')
            ->assertSee('CO-DELIVERED')
            ->assertDontSee('CO-PENDING')
            ->assertDontSee('CO-CANCELLED');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['status' => 'processing']))
            ->assertOk()
            ->assertSee('CO-PROCESSING')
            ->assertDontSee('CO-SHIPPED')
            ->assertDontSee('CO-PENDING');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['status' => 'shipped']))
            ->assertOk()
            ->assertSee('CO-SHIPPED')
            ->assertDontSee('CO-PROCESSING')
            ->assertDontSee('CO-DELIVERED');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['status' => 'delivered']))
            ->assertOk()
            ->assertSee('CO-DELIVERED')
            ->assertDontSee('CO-SHIPPED');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['status' => 'cancelled']))
            ->assertOk()
            ->assertSee('CO-CANCELLED')
            ->assertDontSee('CO-PENDING')
            ->assertDontSee('CO-SHIPPED');
    }

    public function test_partner_can_combine_search_and_status_filter(): void
    {
        $partner = $this->partner();

        $this->orderFor($partner, ['order_code' => 'CO-COMBINE-PAID', 'payment_status' => 'paid'], ['product_name' => 'Vanda Tricolor']);
        $this->orderFor($partner, ['order_code' => 'CO-COMBINE-PENDING', 'payment_status' => 'pending'], ['product_name' => 'Vanda Tricolor']);
        $this->orderFor($partner, ['order_code' => 'CO-COMBINE-LAIN', 'payment_status' => 'paid'], ['product_name' => 'Cattleya Hybrid']);

        $this->actingAs($partner)
            ->get(route('partner.orders', ['search' => 'Vanda', 'status' => 'paid']))
            ->assertOk()
            ->assertSee('CO-COMBINE-PAID')
            ->assertDontSee('CO-COMBINE-PENDING')
            ->assertDontSee('CO-COMBINE-LAIN');
    }

    public function test_partner_orders_are_paginated_and_keep_filter_query_string(): void
    {
        $partner = $this->partner();
        $otherPartner = $this->partner(['email' => 'other-partner@example.com']);

        for ($i = 1; $i <= 12; $i++) {
            $this->orderFor($partner, [
                'order_code' => sprintf('CO-PAGE-%03d', $i),
                'payment_status' => 'paid',
            ]);
        }

        $this->orderFor($otherPartner, [
            'order_code' => 'CO-PAGE-OTHER-PARTNER',
            'payment_status' => 'paid',
        ]);

        $firstPage = $this->actingAs($partner)
            ->get(route('partner.orders', ['search' => 'CO-PAGE', 'status' => 'paid']))
            ->assertOk()
            ->assertViewHas('orders', function ($orders) {
                return $orders->total() === 12
                    && $orders->count() === 10
                    && $orders->lastPage() === 2
                    && $orders->hasMorePages();
            })
            ->assertSee('Next &raquo;', false)
            ->assertSee('search=CO-PAGE', false)
            ->assertSee('status=paid', false)
            ->assertDontSee('CO-PAGE-OTHER-PARTNER');

        $orders = $firstPage->viewData('orders');
        $this->assertStringContainsString('search=CO-PAGE', $orders->nextPageUrl());
        $this->assertStringContainsString('status=paid', $orders->nextPageUrl());

        $this->actingAs($partner)
            ->get($orders->nextPageUrl())
            ->assertOk()
            ->assertViewHas('orders', function ($orders) {
                return $orders->total() === 12
                    && $orders->count() === 2
                    && $orders->currentPage() === 2;
            })
            ->assertSee('Halaman 2 dari 2')
            ->assertSee('&laquo; Prev', false);
    }

    public function test_orders_page_shows_filter_form_and_empty_search_state(): void
    {
        $partner = $this->partner();

        $this->actingAs($partner)
            ->get(route('partner.orders'))
            ->assertOk()
            ->assertSee('name="search"', false)
            ->assertSee('name="status"', false)
            ->assertSee('Belum ada pesanan.');

        $this->actingAs($partner)
            ->get(route('partner.orders', ['search' => 'tidak-ada']))
            ->assertOk()
            ->assertSee('Tidak ada pesanan yang cocok.')
            ->assertSee('Reset Filter');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTrackingEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    private const ORDER_STATUS_RANK = [
        'pending' => 0,
        'menunggu_validasi' => 0,
        'diproses' => 0,
        'shipped' => 1,
        'dikirim' => 1,
        'delivered' => 2,
        'selesai' => 2,
    ];

    /**
     * Admin: form untuk mengisi kurir, resi, dan status pengiriman.
     */
    public function edit(Order $order): View|RedirectResponse
    {
        if ($blocked = $this->trackingBlockedResponse($order)) {
            return $blocked;
        }

        $order->load('trackingEvents');

        return view('admin.order-tracking', [
            'order' => $order,
            'statuses' => OrderTrackingEvent::STATUSES,
        ]);
    }

    /**
     * Admin: simpan data kurir dan catat satu kejadian baru di riwayat.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        if ($blocked = $this->trackingBlockedResponse($order)) {
            return $blocked;
        }

        $data = $request->validate([
            'courier' => ['required', 'string', 'max:50'],
            'tracking_number' => ['required', 'string', 'max:80'],
            'status' => ['required', Rule::in(array_keys(OrderTrackingEvent::STATUSES))],
            'location' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'courier.required' => 'Nama kurir wajib diisi.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
            'status.required' => 'Status pengiriman wajib dipilih.',
            'status.in' => 'Status pengiriman tidak valid.',
        ]);

        $attributes = [
            'courier' => $data['courier'],
            'tracking_number' => $data['tracking_number'],
        ];

        // Sinkronkan status pesanan mengikuti progres tracking, tanpa menurunkan status yang sudah lebih maju.
        $targetOrderStatus = match ($data['status']) {
            'diserahkan_kurir', 'dalam_perjalanan', 'tiba_di_kota_tujuan' => 'shipped',
            'terkirim' => 'delivered',
            default => 'pending',
        };

        $currentRank = self::ORDER_STATUS_RANK[$order->order_status] ?? 0;
        $targetRank = self::ORDER_STATUS_RANK[$targetOrderStatus];

        if ($targetRank > $currentRank) {
            $attributes['order_status'] = $targetOrderStatus;
        }

        $isShippedOrLater = in_array($data['status'], [
            'diserahkan_kurir',
            'dalam_perjalanan',
            'tiba_di_kota_tujuan',
            'terkirim',
        ], true);

        if ($isShippedOrLater && ! $order->shipped_at) {
            $attributes['shipped_at'] = now();
        }

        if ($data['status'] === 'terkirim' && ! $order->delivered_at) {
            $attributes['delivered_at'] = now();
        }

        $oldOrderStatus = $order->order_status;

        DB::transaction(function () use ($order, $attributes, $data) {
            $order->update($attributes);

            $order->trackingEvents()->create([
                'status' => $data['status'],
                'location' => $data['location'] ?? null,
                'note' => $data['note'] ?? null,
                'occurred_at' => now(),
            ]);
        });

        if ($order->order_status !== $oldOrderStatus) {
            $order->sendStatusEmail('shipping');
        }

        return redirect()
            ->route('admin.orders.tracking', $order)
            ->with('success', 'Informasi pengiriman berhasil diperbarui.');
    }

    /**
     * Tolak perubahan tracking untuk pesanan yang belum dibayar atau sudah dibatalkan.
     */
    private function trackingBlockedResponse(Order $order): ?RedirectResponse
    {
        if (in_array($order->payment_status, ['cancelled', 'refunded'], true) || $order->order_status === 'cancelled') {
            return redirect()
                ->route('admin.order.detail', $order->id)
                ->with('error', 'Pesanan sudah dibatalkan. Tracking pengiriman tidak dapat diperbarui.');
        }

        if ($order->payment_status !== 'paid') {
            return redirect()
                ->route('admin.order.detail', $order->id)
                ->with('error', 'Validasi pembayaran terlebih dahulu sebelum memperbarui tracking pengiriman.');
        }

        return null;
    }

    /**
     * Partner: lihat alur pengiriman, hanya untuk pesanan miliknya sendiri.
     */
    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 404);

        $order->load('trackingEvents');

        return view('partner.order-tracking', [
            'order' => $order,
        ]);
    }
}
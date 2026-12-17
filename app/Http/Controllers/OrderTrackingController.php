<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTrackingEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderTrackingController extends Controller
{
    /**
     * Admin: form untuk mengisi kurir, resi, dan status pengiriman.
     */
    public function edit(Order $order): View
    {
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

        if ($data['status'] === 'diserahkan_kurir' && ! $order->shipped_at) {
            $attributes['shipped_at'] = now();
        }

        if ($data['status'] === 'terkirim') {
            $attributes['delivered_at'] = now();
        }

        $order->update($attributes);

        $order->trackingEvents()->create([
            'status' => $data['status'],
            'location' => $data['location'] ?? null,
            'note' => $data['note'] ?? null,
            'occurred_at' => now(),
        ]);

        return redirect()
            ->route('admin.orders.tracking', $order)
            ->with('success', 'Informasi pengiriman berhasil diperbarui.');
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
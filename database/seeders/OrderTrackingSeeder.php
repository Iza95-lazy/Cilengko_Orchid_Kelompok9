<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrderTrackingSeeder extends Seeder
{
    public function run(): void
    {
        // Pakai partner yang sudah ada, kalau belum ada buat satu akun contoh.
        $partner = User::where('role', 'partner')->first()
            ?? User::create([
                'name' => 'Partner Contoh',
                'email' => 'partner.contoh@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'partner',
            ]);

        $orders = [
            [
                'order_code' => 'CO-DEMO-001',
                'business_name' => 'Toko Anggrek Sejahtera',
                'city' => 'Purwokerto',
                'order_status' => 'diproses',
                'courier' => null,
                'tracking_number' => null,
                'events' => [],
            ],
            [
                'order_code' => 'CO-DEMO-002',
                'business_name' => 'Nursery Hijau Lestari',
                'city' => 'Bandung',
                'order_status' => 'dikirim',
                'courier' => 'JNE',
                'tracking_number' => 'JNE1234567890',
                'events' => [
                    ['dikemas', 'Gudang Cilengko', 'Pesanan sedang dikemas.', 3],
                    ['diserahkan_kurir', 'Gudang Cilengko', 'Paket diserahkan ke kurir.', 2],
                    ['dalam_perjalanan', 'Hub Purwokerto', null, 1],
                ],
            ],
            [
                'order_code' => 'CO-DEMO-003',
                'business_name' => 'Kebun Anggrek Mandiri',
                'city' => 'Yogyakarta',
                'order_status' => 'selesai',
                'courier' => 'J&T',
                'tracking_number' => 'JT0987654321',
                'events' => [
                    ['dikemas', 'Gudang Cilengko', null, 6],
                    ['diserahkan_kurir', 'Gudang Cilengko', null, 5],
                    ['dalam_perjalanan', 'Hub Semarang', null, 4],
                    ['tiba_di_kota_tujuan', 'Yogyakarta', 'Paket tiba di kota tujuan.', 2],
                    ['terkirim', 'Yogyakarta', 'Diterima oleh pemesan.', 1],
                ],
            ],
        ];

        foreach ($orders as $data) {
            $events = $data['events'];
            unset($data['events']);

            $order = Order::updateOrCreate(
                ['order_code' => $data['order_code']],
                $data + [
                    'user_id' => $partner->id,
                    'contact_person' => $partner->name,
                    'whatsapp' => '081234567890',
                    'address' => 'Jl. Anggrek No. 10',
                    'postal_code' => '53111',
                    'payment_method' => 'Transfer Bank',
                    'subtotal' => 750000,
                    'shipping_cost' => 25000,
                    'total' => 775000,
                    'total_pots' => 10,
                    'payment_status' => 'pending_verification',
                    'shipped_at' => $events ? now()->subDays($events[1][3] ?? 1) : null,
                    'delivered_at' => $data['order_status'] === 'selesai' ? now()->subDay() : null,
                ]
            );

            // Hapus riwayat lama dulu supaya seeder aman dijalankan berulang.
            $order->trackingEvents()->delete();

            foreach ($events as [$status, $location, $note, $daysAgo]) {
                $order->trackingEvents()->create([
                    'status' => $status,
                    'location' => $location,
                    'note' => $note,
                    'occurred_at' => now()->subDays($daysAgo),
                ]);
            }
        }
    }
}

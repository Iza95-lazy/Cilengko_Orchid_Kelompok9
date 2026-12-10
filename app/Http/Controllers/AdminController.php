<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard overview.
     */
    public function dashboard(): View
    {
        $kpis = [
            [
                'label' => 'Total pengunjung',
                'icon' => 'ph-eye',
                'value' => '12.840',
                'badge' => '18,6%',
                'hint' => 'vs bulan lalu',
            ],
            [
                'label' => 'Katalog aktif',
                'icon' => 'ph-cube',
                'value' => '124',
                'badge' => '+ 8',
                'hint' => 'anggrek baru bulan ini',
            ],
            [
                'label' => 'Pesan masuk',
                'icon' => 'ph-chat-text',
                'value' => '38',
                'badge' => '8 belum dibaca',
                'hint' => 'butuh tanggapan Anda',
            ],
            [
                'label' => 'Rata-rata ulasan',
                'icon' => 'ph-star',
                'value' => '4,9 / 5',
                'badge' => '126 ulasan',
                'hint' => 'dari pencinta anggrek',
            ],
        ];

        $visitorSeries = [
            ['date' => '01 Nov', 'value' => 240],
            ['date' => '02 Nov', 'value' => 270],
            ['date' => '03 Nov', 'value' => 265],
            ['date' => '04 Nov', 'value' => 295],
            ['date' => '05 Nov', 'value' => 305],
            ['date' => '06 Nov', 'value' => 270],
            ['date' => '07 Nov', 'value' => 325],
            ['date' => '08 Nov', 'value' => 335],
            ['date' => '09 Nov', 'value' => 310],
            ['date' => '10 Nov', 'value' => 365],
            ['date' => '11 Nov', 'value' => 395],
            ['date' => '12 Nov', 'value' => 425],
            ['date' => '13 Nov', 'value' => 405],
            ['date' => '14 Nov', 'value' => 370],
            ['date' => '15 Nov', 'value' => 410],
            ['date' => '16 Nov', 'value' => 445],
            ['date' => '17 Nov', 'value' => 475],
            ['date' => '18 Nov', 'value' => 495],
            ['date' => '19 Nov', 'value' => 465],
            ['date' => '20 Nov', 'value' => 505],
            ['date' => '21 Nov', 'value' => 525],
            ['date' => '22 Nov', 'value' => 500],
            ['date' => '23 Nov', 'value' => 545],
            ['date' => '24 Nov', 'value' => 580],
            ['date' => '25 Nov', 'value' => 540],
            ['date' => '26 Nov', 'value' => 605],
            ['date' => '27 Nov', 'value' => 565],
            ['date' => '28 Nov', 'value' => 645],
            ['date' => '29 Nov', 'value' => 600],
            ['date' => '30 Nov', 'value' => 675],
        ];

        $marketplaceClicks = [
            [
                'name' => 'Shopee',
                'clicks' => '724 klik',
                'percent' => 58,
                'bar_class' => 'progress-bar__fill--green',
            ],
            [
                'name' => 'TikTok Shop',
                'clicks' => '337 klik',
                'percent' => 27,
                'bar_class' => 'progress-bar__fill--dark',
            ],
            [
                'name' => 'Instagram',
                'clicks' => '187 klik',
                'percent' => 15,
                'bar_class' => 'progress-bar__fill--soft',
            ],
        ];

        $orchids = [
            [
                'name' => 'Phalaenopsis White',
                'sku' => 'CO-PH-001',
                'stock' => '48 pot',
                'status' => 'Aktif',
                'status_key' => 'aktif',
                'updated_at' => 'Hari ini',
                'image' => 'images/anggrek-putih.png',
            ],
            [
                'name' => 'Phalaenopsis Classic',
                'sku' => 'CO-PH-002',
                'stock' => '32 pot',
                'status' => 'Aktif',
                'status_key' => 'aktif',
                'updated_at' => 'Hari ini',
                'image' => 'images/giselle-rumput.png',
            ],
            [
                'name' => 'Phalaenopsis Mini',
                'sku' => 'CO-PH-003',
                'stock' => '8 pot',
                'status' => 'Aktif',
                'status_key' => 'aktif',
                'updated_at' => '29 Nov 2026',
                'image' => 'images/haerin-hijau.png',
            ],
            [
                'name' => 'Phalaenopsis Premium',
                'sku' => 'CO-PH-004',
                'stock' => '0 pot',
                'status' => 'Draf',
                'status_key' => 'draf',
                'updated_at' => '29 Nov 2026',
                'image' => 'images/hero-greenhouse.png',
            ],
        ];

        $recentMessages = [
            [
                'sender' => 'Siti Rahma',
                'time' => '8 menit lalu',
                'excerpt' => 'Apakah Phalaenopsis White masih tersedia?',
                'unread' => true,
            ],
            [
                'sender' => 'Budi Santoso',
                'time' => '24 menit lalu',
                'excerpt' => 'Boleh minta informasi perawatan anggrek?',
                'unread' => true,
            ],
        ];

        return view('admin.dashboard', compact(
            'kpis',
            'visitorSeries',
            'marketplaceClicks',
            'orchids',
            'recentMessages'
        ));
    }
}

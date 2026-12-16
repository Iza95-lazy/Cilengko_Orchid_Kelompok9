<?php

namespace Database\Seeders;

use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            [
                'nama_pelanggan' => 'Aeri Uchinaga',
                'role' => 'Plant Collector',
                'isi_ulasan' => 'The orchid collection at Cilengko Orchid is truly amazing! The flowers are fresh, vibrant, and they continue to thrive even after bringing them home. The staff is so friendly and gave great care tips.',
                'rating' => 5,
            ],
            [
                'nama_pelanggan' => 'Kim Haerin',
                'role' => 'Plant Collector',
                'isi_ulasan' => 'The orchid collection at Cilengko Orchid is truly amazing! The flowers are fresh, vibrant, and they continue to thrive even after bringing them home. The staff is so friendly and gave great care tips.',
                'rating' => 5,
            ],
        ];

        foreach ($reviews as $review) {
            Testimoni::updateOrCreate(
                ['nama_pelanggan' => $review['nama_pelanggan']],
                [
                    'role' => $review['role'],
                    'isi_ulasan' => $review['isi_ulasan'],
                    'rating' => $review['rating'],
                    'is_approved' => true,
                ]
            );
        }
    }
}

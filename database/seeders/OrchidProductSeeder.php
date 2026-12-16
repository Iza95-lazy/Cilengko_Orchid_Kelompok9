<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class OrchidProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Rentang Harga Bawah (30rb - 55rb)
            ['name' => 'Dendrobium Sonia', 'sku' => 'AGK-DEN-001', 'price' => 35000, 'stock' => 80],
            ['name' => 'Phalaenopsis Mini', 'sku' => 'AGK-PHA-002', 'price' => 40000, 'stock' => 100],
            ['name' => 'Oncidium Golden Shower', 'sku' => 'AGK-ONC-003', 'price' => 45000, 'stock' => 75],
            ['name' => 'Dendrobium Caesar', 'sku' => 'AGK-DEN-004', 'price' => 50000, 'stock' => 90],
            ['name' => 'Cattleya Hybrid Pink', 'sku' => 'AGK-CAT-005', 'price' => 55000, 'stock' => 60],

            // Rentang Harga Menengah (60rb - 85rb)
            ['name' => 'Phalaenopsis White', 'sku' => 'AGK-PHA-006', 'price' => 65000, 'stock' => 85],
            ['name' => 'Phalaenopsis Classic', 'sku' => 'AGK-PHA-007', 'price' => 70000, 'stock' => 95],
            ['name' => 'Vanda Tricolor', 'sku' => 'AGK-VAN-008', 'price' => 75000, 'stock' => 50],
            ['name' => 'Cattleya Walkeriana', 'sku' => 'AGK-CAT-009', 'price' => 80000, 'stock' => 70],
            ['name' => 'Dendrobium Spectabile', 'sku' => 'AGK-DEN-010', 'price' => 85000, 'stock' => 65],

            // Rentang Harga Atas (90rb - 115rb)
            ['name' => 'Phalaenopsis Premium', 'sku' => 'AGK-PHA-011', 'price' => 95000, 'stock' => 55],
            ['name' => 'Paphiopedilum Slipper', 'sku' => 'AGK-PAP-012', 'price' => 105000, 'stock' => 60],
            ['name' => 'Vanda Coerulea', 'sku' => 'AGK-VAN-013', 'price' => 110000, 'stock' => 80],
            ['name' => 'Grammatophyllum Speciosum', 'sku' => 'AGK-GRA-014', 'price' => 115000, 'stock' => 50],
            ['name' => 'Cattleya Labiata', 'sku' => 'AGK-CAT-015', 'price' => 115000, 'stock' => 90],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'status' => 'aktif', // Semua diset aktif agar muncul di katalog
                ]
            );
        }
    }
}
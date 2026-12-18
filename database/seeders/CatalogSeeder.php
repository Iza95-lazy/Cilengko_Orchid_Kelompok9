<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalogs = [
            [
                'nama_produk' => 'Dendrobium Sonia',
                'deskripsi' => 'Dendrobium Sonia memikat dengan bunga berwarna cerah yang tumbuh lebat sepanjang tangkai. Varietas ini tahan lama dan mudah beradaptasi, cocok untuk dekorasi rumah, kantor, maupun hadiah spesial.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Phalaenopsis Mini',
                'deskripsi' => 'Phalaenopsis Mini adalah anggrek bulan berukuran mungil dengan kelopak elegan. Perawatannya relatif mudah sehingga sangat ideal untuk pemula yang baru mulai mencintai anggrek.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Oncidium Golden Shower',
                'deskripsi' => 'Oncidium Golden Shower tampil dengan kuntum kuning keemasan yang melimpah seperti hujan emas. Anggrek ini menyukai cahaya terang dan memberikan kesan ceria pada ruangan.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Dendrobium Caesar',
                'deskripsi' => 'Dendrobium Caesar dikenal dengan gradasi ungu kebiruan yang anggun pada kelopaknya. Bunga mewah ini sering menjadi pilihan untuk dekorasi acara formal dan hadiah eksklusif.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Cattleya Hybrid Pink',
                'deskripsi' => 'Cattleya Hybrid Pink memancarkan pesona lembut melalui kelopak merah muda dengan aroma harum yang khas. Anggrek ini cocok untuk mempercantik meja tamu atau ruang keluarga.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Phalaenopsis White',
                'deskripsi' => 'Phalaenopsis White adalah anggrek bulan putih klasik yang elegan dan timeless. Kelopaknya bersih dengan warna putih polos, cocok untuk pernikahan, dekorasi minimalis, maupun hadiah formal.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Phalaenopsis Classic',
                'deskripsi' => 'Phalaenopsis Classic menghadirkan keanggunan klasik dengan bunga putih lembut dan sedikit sentuhan kuning di bagian tengah. Tahan lama dan mudah dirawat di dalam ruangan.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Vanda Tricolor',
                'deskripsi' => 'Vanda Tricolor memukau dengan pola totol ungu kemerahan di atas latar putih. Anggrek ini dikenal kuat, rajin berbunga, dan memerlukan pencahayaan cukup agar tumbuh optimal.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Cattleya Walkeriana',
                'deskripsi' => 'Cattleya Walkeriana adalah spesies langka dengan bunga besar berwarna ungu muda dan aroma manis. Cocok untuk kolektor yang mencari anggrek eksotis bernilai tinggi.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Dendrobium Spectabile',
                'deskripsi' => 'Dendrobium Spectabile tampil unik dengan kelopak bercorak garis dan totol menyerupai motif etnik. Bentuknya eksotis dengan warna krem kehijauan yang khas.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Phalaenopsis Premium',
                'deskripsi' => 'Phalaenopsis Premium adalah pilihan terbaik dengan bunga besar, warna merata, dan bentuk kelopak sempurna. Cocok untuk pajangan kelas atas maupun hadiah mewah.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Paphiopedilum Slipper',
                'deskripsi' => 'Paphiopedilum Slipper dikenal dengan bentuk bibir menyerupai sepatu yang unik. Anggrek ini memikat kolektor karena bentuknya yang khas dan perawatannya relatif menantang.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Vanda Coerulea',
                'deskripsi' => 'Vanda Coerulea adalah anggrek langka dengan bunga biru keunguan yang memikat. Salah satu spesies Vanda paling dicari karena warna birunya yang unik.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Grammatophyllum Speciosum',
                'deskripsi' => 'Grammatophyllum Speciosum atau anggrek tebu adalah spesies raksasa dengan tandan bunga besar berwarna kuning kehijauan dan corak cokelat. Cocok untuk taman dan dekorasi ruang terbuka.',
                'gambar' => '',
            ],
            [
                'nama_produk' => 'Cattleya Labiata',
                'deskripsi' => 'Cattleya Labiata adalah ratu anggrek dengan bunga besar berwarna ungu keunguan dan bibir mencolok. Aroma harumnya menjadikannya favorit para kolektor.',
                'gambar' => '',
            ],
        ];

        foreach ($catalogs as $item) {
            $catalog = Catalog::firstOrNew(['nama_produk' => $item['nama_produk']]);
            $catalog->fill($item);

            $productId = Product::where('name', $item['nama_produk'])->value('id');
            if ($productId) {
                $catalog->product_id = $productId;
            }

            $catalog->save();
        }
    }
}
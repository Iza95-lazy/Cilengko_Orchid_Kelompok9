<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
         $featuredProducts = Product::where('status', 'aktif')
                                   ->inRandomOrder()
                                   ->take(3)
                                   ->get();

        return view('home', compact('featuredProducts'));
    }

    public function catalog(Request $request)
    {
        // mengambil data yang status nya akftif di database
        $query = Product::where('status', 'aktif');

        // 2. Logika Pencarian (Search bar)
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // filter harga dan stok
        if ($request->has('filter') && $request->filter == 'ready_stock') {
            $query->where('stock', '>', 0);
        }

        if ($request->has('sort')) {
            if ($request->sort == 'harga_terendah') {
                $query->orderBy('price', 'asc'); // Urutkan dari harga murah ke mahal
            } elseif ($request->sort == 'harga_tertinggi') {
                $query->orderBy('price', 'desc'); // Urutkan dari harga mahal ke murah
            }
        } else {
            // Default: Urutkan dari produk terbaru
            $query->latest();
        }

       $products = $query->latest()->paginate(12)->withQueryString(); 

        return view('catalog', compact('products'));
    }

    public function partnerProduct(Request $request)
    {
        // Ambil semua produk (atau khusus yang aktif)
        $query = Product::where('status', 'aktif');

        // Fitur Search
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Ambil datanya (bisa pakai paginate atau get semua)
        // Karena ini halaman partner-product (katalog internal), kita pakai paginate(12) juga
        $products = $query->latest()->paginate(12)->withQueryString();

        // Kirim variabel $products ke view
        return view('partner-product', compact('products'));
    }

    public function showDetail($id)
    {
        // Cari produk berdasarkan ID yang diklik
        $product = Product::findOrFail($id);

        // Kirim data produk ke view catalog-detail
        return view('catalog-detail', compact('product'));
    }
}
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
}
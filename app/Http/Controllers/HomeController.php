<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


class HomeController extends Controller
{
    public function index(Request $request)
    {
         $featuredProducts = Product::where('status', 'aktif')
                                   ->inRandomOrder()
                                   ->take(3)
                                   ->get();

        $reviews = Testimoni::where('is_approved', true)
            ->orderBy('id_testimoni', 'asc')
            ->get();

        return view('home', compact('featuredProducts', 'reviews'));
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'role' => ['required', 'string', 'max:100'],
            'isi_ulasan' => ['required', 'string', 'max:1000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        // Identitas pengulas diambil dari akun yang login, bukan dari input form.
        Testimoni::create([
            'user_id' => $user->id,
            'nama_pelanggan' => $user->name,
            'role' => $validated['role'],
            'isi_ulasan' => $validated['isi_ulasan'],
            'rating' => $validated['rating'],
            'is_approved' => false,
        ]);

        return back()->with('review_success', 'Terima kasih! Ulasan Anda berhasil dikirim dan menunggu persetujuan admin.');
    }

    public function catalog(Request $request)
    {
        $search = Product::normalizeSearchTerm($request->query('search'));

        $query = Product::query()
            ->where('status', 'aktif')
            ->search($search);

        // Filter stok tersedia
        if ($request->query('filter') === 'ready_stock') {
            $query->where('stock', '>', 0);
        }

        // Urutkan produk
        $sort = $request->query('sort');
        if ($sort === 'harga_terendah') {
            $query->orderBy('price')->orderByDesc('id');
        } elseif ($sort === 'harga_tertinggi') {
            $query->orderByDesc('price')->orderByDesc('id');
        } else {
            // Default: Urutkan dari produk terbaru
            $query->latest()->orderByDesc('id');
        }

        $products = $query->with('catalog')->paginate(12)->withQueryString();

        return view('catalog', compact('products', 'search'));
    }

    public function partnerProduct(Request $request)
    {
        $search = Product::normalizeSearchTerm($request->query('search'));

        // Ambil produk yang aktif
        $query = Product::query()
            ->where('status', 'aktif')
            ->search($search);

        // Filter stok tersedia
        if ($request->query('filter') === 'ready_stock') {
            $query->where('stock', '>', 0);
        }

        // Urutkan produk
        $sort = $request->query('sort');
        if ($sort === 'harga_terendah') {
            $query->orderBy('price')->orderByDesc('id');
        } elseif ($sort === 'harga_tertinggi') {
            $query->orderByDesc('price')->orderByDesc('id');
        } else {
            $query->latest()->orderByDesc('id');
        }

        $products = $query->with('catalog')->paginate(12)->withQueryString();

        // Kirim variabel $products ke view
        return view('partner.partner-product', compact('products', 'search'));
    }

    public function showDetail($id)
    {
        $product = Product::where('status', 'aktif')
            ->with('catalog')
            ->findOrFail($id);

        // Kirim data produk ke view catalog-detail
        return view('catalog-detail', compact('product'));
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_contact' => ['required', 'string', 'email', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'sender_name' => $validated['sender_name'],
            'sender_contact' => $validated['sender_contact'],
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim.');
    }
}
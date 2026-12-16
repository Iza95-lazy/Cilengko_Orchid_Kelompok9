<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Partner;

class PartnerController extends Controller
{

    public function index()
    {
        // Ambil 3 produk untuk ditampilkan di halaman /partner (mirip seperti Home)
        $featuredProducts = Product::where('status', 'aktif')
            ->inRandomOrder()
            ->take(5)
            ->get();

        return view('partner.index', compact('featuredProducts'));
    }

    public function productDetail($id)
    {
        // Ambil produk berdasarkan ID
        $product = Product::findOrFail($id);

        // Kirim ke view
        return view('partner.product-detail', compact('product'));
    }

    public function checkout()
    {
        $user = Auth::user();
        $partner = Partner::where('email', $user->email)->first();

        // Ambil data keranjang dari Session
        $cart = session()->get('cart', []);
        $subtotal = 0;
        $totalPots = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalPots += $item['quantity'];
        }

        $shippingCost = 250000;
        $total = $subtotal + $shippingCost;
        return view('partner.checkout', compact('partner', 'cart', 'subtotal', 'totalPots', 'shippingCost', 'total'));
    }

    public function buyNow(Request $request, $productId)
    {
        $product = Product::where('status', 'aktif')->findOrFail($productId);
        $qty = max((int) $request->input('qty', 20), 20); // minimum 20 pot

        // Isi session cart hanya dengan produk ini
        session()->put('cart', [
            $product->id => [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $qty,
                'sku' => $product->sku ?? null,
                'image' => 'images/anggrek-putih.png',
            ],
        ]);

        return redirect()->route('checkout');
    }


    public function payment(Request $request)
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        $totalPots = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalPots += $item['quantity'];
        }

        $shippingCost = 250000;
        $total = $subtotal + $shippingCost;

        $paymentMethod = request('payment_method', 'BCA Virtual Account'); // Jika tidak ada, default ke BCA
        $orderId = 'CO-' . date('Ymd') . '-' . rand(100, 999);

        $businessName = $request->input('business_name', 'Nama Bisnis Tidak Diketahui');
        $contactPerson = $request->input('contact_person', '-');
        $whatsapp = $request->input('whatsapp', '-');
        $address = $request->input('address', '-');
        $city = $request->input('city', '-');
        $postalCode = $request->input('postal_code', '-');

        return view('partner.payment', compact(
            'cart',
            'subtotal',
            'totalPots',
            'shippingCost',
            'total',
            'paymentMethod',
            'orderId',
            'businessName',
            'contactPerson',
            'whatsapp',
            'address',
            'city',
            'postalCode'
        ));

    }

    public function dashboard()
    {
        return view('partner.dashboard');
    }

    public function profile()
    {
        $user = Auth::user();
        // Ambil data bisnis dari tabel partner berdasarkan email user
        $partner = Partner::where('email', $user->email)->first();

        return view('partner.profile', compact('user', 'partner'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:120',
            'business_name' => 'required|string|max:150',
            'whatsapp_number' => 'required|string|max:20',
            'password' => 'nullable|min:8|confirmed', // Password opsional
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', //ini juga opsional buat fp partner
        ]);

        if ($request->hasFile('avatar')) {
            // Hapus foto lama jika ada (opsional, agar tidak menumpuk di server)
            if ($user->avatar && file_exists(public_path('images/avatars/' . $user->avatar))) {
                unlink(public_path('images/avatars/' . $user->avatar));
            }

            // Simpan foto baru
            $file = $request->file('avatar');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Pindahkan ke folder public/images/avatars
            $file->move(public_path('images/avatars'), $filename);

            // Simpan nama file ke database
            $user->avatar = $filename;
        }

        // Update tabel users (Nama & Password)
        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Update tabel partner (Data Bisnis), buat baru jika belum ada
        $partner = Partner::firstOrNew(['email' => $user->email]);
        $partner->nama_partner = $request->business_name;
        $partner->no_telepon = $request->whatsapp_number;
        // Kolom alamat & logo wajib terisi, form profil belum punya input-nya
        $partner->alamat = $partner->alamat ?: '-';
        $partner->logo = $partner->logo ?: '-';
        $partner->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
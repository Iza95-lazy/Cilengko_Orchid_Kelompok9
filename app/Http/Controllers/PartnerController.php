<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Partner;
use App\Services\CartService;
use RuntimeException;

class PartnerController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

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
        $product = Product::with('catalog')->findOrFail($id);
        // Kirim ke view
        return view('partner.product-detail', compact('product'));
    }

    public function checkout()
    {
        $user = Auth::user();
        $partner = Partner::where('email', $user->email)->first();

        // Ambil data keranjang dari database (fallback session untuk cart lama)
        $cart = $this->cartService->items();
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

        if ($qty > $product->stock) {
            return redirect()->back()->with('error', 'Stok ' . $product->name . ' tidak cukup. Tersedia ' . $product->stock . ' pot.');
        }

        $existingPending = Order::where('user_id', Auth::id())
            ->where('payment_status', 'pending')
            ->whereHas('items', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            })
            ->first();

        if ($existingPending) {
            return redirect()->route('payment.show', ['order_code' => $existingPending->order_code])
                ->with('info', 'Anda masih punya order pending untuk produk ini. Silakan lanjutkan pembayaran atau batalkan dulu.');
        }

        // Ganti isi keranjang dengan produk ini saja
        $this->cartService->replaceWith(Auth::id(), $product, $qty);

        session()->forget('current_order_code');
        return redirect()->route('checkout');
    }


    public function payment(Request $request)
    {
        // Jika order_code dikirim ulang, arahkan ke halaman pembayaran yang sudah ada.
        if ($request->filled('order_code')) {
            $existingOrder = Order::where('order_code', $request->input('order_code'))
                ->where('user_id', Auth::id())
                ->first();

            if ($existingOrder) {
                session(['current_order_code' => $existingOrder->order_code]);

                return redirect()->route('payment.show', ['order_code' => $existingOrder->order_code])
                    ->with('info', 'Anda masih punya order pending. Lanjutkan pembayaran atau batalkan dulu.');
            }

            return redirect()->route('checkout')->with('error', 'Pesanan tidak ditemukan.');
        }

        $cart = $this->cartService->items();

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $subtotal = 0;
        $totalPots = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalPots += $item['quantity'];
        }

        $shippingCost = 250000;
        $total = $subtotal + $shippingCost;

        $paymentMethod = $request->input('payment_method', 'BCA Virtual Account');
        $businessName = $request->input('business_name', 'Nama Bisnis Tidak Diketahui');
        $contactPerson = $request->input('contact_person', '-');
        $whatsapp = $request->input('whatsapp', '-');
        $address = $request->input('address', '-');
        $city = $request->input('city', '-');
        $postalCode = $request->input('postal_code', '-');

        $productIds = array_keys($cart);
        $existingPending = Order::where('user_id', Auth::id())
            ->where('payment_status', 'pending')
            ->whereHas('items', function ($q) use ($productIds) {
                $q->whereIn('product_id', $productIds);
            })
            ->first();

        if ($existingPending) {
            session(['current_order_code' => $existingPending->order_code]);

            return redirect()->route('payment.show', ['order_code' => $existingPending->order_code])
                ->with('info', 'Anda masih punya order pending untuk produk ini. Lanjutkan pembayaran atau batalkan dulu.');
        }

        foreach ($cart as $pid => $item) {
            $product = Product::find($pid);
            if ($product && $product->stock < $item['quantity']) {
                return back()->with('error', "Stok {$product->name} tidak cukup. Tersedia {$product->stock} pot.");
            }
        }

        do {
            $orderCode = 'CO-' . date('Ymd') . '-' . rand(100, 999);
        } while (Order::where('order_code', $orderCode)->exists());

        $createdOrder = null;

        try {
            DB::transaction(function () use (
                $cart,
                $orderCode,
                $businessName,
                $contactPerson,
                $whatsapp,
                $address,
                $city,
                $postalCode,
                $paymentMethod,
                $subtotal,
                $shippingCost,
                $total,
                $totalPots,
                &$createdOrder
            ) {
                $products = Product::whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // Validasi stok dulu sebelum membuat order & mengurangi stok
                foreach ($cart as $productId => $item) {
                    $product = $products->get($productId);
                    $quantity = (int) ($item['quantity'] ?? 0);

                    if (!$product) {
                        throw new RuntimeException('Produk ' . ($item['name'] ?? $productId) . ' sudah tidak tersedia.');
                    }

                    if ($quantity < 1 || $quantity > $product->stock) {
                        throw new RuntimeException(
                            'Stok ' . $product->name . ' tidak cukup. Tersedia ' . $product->stock . ' pot, diminta ' . $quantity . ' pot.'
                        );
                    }
                }

                // Kurangi stok produk sesuai jumlah yang dipesan
                foreach ($cart as $productId => $item) {
                    $product = $products->get($productId);
                    $product->decrement('stock', (int) $item['quantity']);
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_code' => $orderCode,
                    'business_name' => $businessName,
                    'contact_person' => $contactPerson,
                    'whatsapp' => $whatsapp,
                    'address' => $address,
                    'city' => $city,
                    'postal_code' => $postalCode,
                    'payment_method' => $paymentMethod,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'total' => $total,
                    'total_pots' => $totalPots,
                    'payment_status' => 'pending',
                    'order_status' => 'pending',
                ]);

                $createdOrder = $order;

                foreach ($cart as $productId => $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $productId,
                        'product_name' => $item['name'],
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                    ]);
                }
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        if ($createdOrder) {
            $createdOrder->sendStatusEmail('created');
        }

        // Simpan kode ke session untuk kelanjutan pembayaran
        session(['current_order_code' => $orderCode]);

        // Redirect (PRG) agar refresh tidak membuat order baru
        return redirect()->route('payment.show', ['order_code' => $orderCode]);
    }

    public function showPayment(Request $request)
    {
        $orderCode = $request->query('order_code') ?: session('current_order_code');

        if (!$orderCode) {
            return redirect()->route('checkout')->with('error', 'Silakan lakukan checkout terlebih dahulu.');
        }

        $order = Order::where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->with('items')
            ->first();

        if (!$order) {
            session()->forget('current_order_code');

            return redirect()->route('partner.orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        session(['current_order_code' => $order->order_code]);

        $cart = [];
        foreach ($order->items as $item) {
            $key = $item->product_id ?? 'item-' . $item->id;
            $cart[$key] = [
                'name' => $item->product_name,
                'sku' => null,
                'quantity' => (int) $item->quantity,
                'price' => (int) $item->price,
                'image' => 'images/anggrek-putih.png',
            ];
        }

        $subtotal = $order->subtotal;
        $shippingCost = $order->shipping_cost;
        $total = $order->total;
        $totalPots = $order->total_pots;
        $paymentMethod = $order->payment_method;
        $businessName = $order->business_name;
        $contactPerson = $order->contact_person;
        $whatsapp = $order->whatsapp;
        $address = $order->address;
        $city = $order->city;
        $postalCode = $order->postal_code;
        $orderCode = $order->order_code;

        return view('partner.payment', compact(
            'cart',
            'subtotal',
            'totalPots',
            'shippingCost',
            'total',
            'paymentMethod',
            'orderCode',
            'businessName',
            'contactPerson',
            'whatsapp',
            'address',
            'city',
            'postalCode'
        ));
    }

    public function orders(Request $request)
    {
        $search = trim((string) ($request->query('search') ?? $request->query('q', '')));
        $paymentStatus = trim((string) $request->query('payment_status', ''));
        $orderStatus = trim((string) $request->query('order_status', ''));
        $status = trim((string) ($request->query('status') ?? $request->query('filter', '')));

        $ordersQuery = Order::query()
            ->where('user_id', Auth::id())
            ->with('items');

        if ($search !== '') {
            $like = '%' . $search . '%';

            $ordersQuery->where(function ($query) use ($like) {
                $query->where('order_code', 'like', $like)
                    ->orWhere('business_name', 'like', $like)
                    ->orWhereHas('items', function ($itemQuery) use ($like) {
                        $itemQuery->where('product_name', 'like', $like);
                    });
            });
        }

        $paymentStatusAliases = [
            'pending' => 'pending',
            'unpaid' => 'pending',
            'pending_payment' => 'pending',
            'menunggu_pembayaran' => 'pending',
            'paid' => 'paid',
            'lunas' => 'paid',
            'failed' => 'failed',
            'gagal' => 'failed',
            'cancelled' => 'cancelled',
            'dibatalkan' => 'cancelled',
            'refunded' => 'refunded',
        ];

        $orderStatusAliases = [
            'pending' => 'pending',
            'processing' => 'pending',
            'diproses' => 'pending',
            'shipped' => 'shipped',
            'dikirim' => 'shipped',
            'delivered' => 'delivered',
            'selesai' => 'delivered',
            'diterima' => 'delivered',
            'cancelled' => 'cancelled',
            'dibatalkan' => 'cancelled',
        ];

        if ($paymentStatus !== '' && isset($paymentStatusAliases[strtolower($paymentStatus)])) {
            $ordersQuery->where('payment_status', $paymentStatusAliases[strtolower($paymentStatus)]);
        }

        if ($orderStatus !== '' && isset($orderStatusAliases[strtolower($orderStatus)])) {
            $ordersQuery->where('order_status', $orderStatusAliases[strtolower($orderStatus)]);
        }

        if ($status !== '') {
            $normalizedStatus = strtolower($status);

            match ($normalizedStatus) {
                'pending_payment', 'unpaid', 'pending', 'menunggu_pembayaran' => $ordersQuery->where('payment_status', 'pending'),
                'paid', 'lunas' => $ordersQuery->where('payment_status', 'paid'),
                'processing', 'diproses' => $ordersQuery
                    ->where('payment_status', 'paid')
                    ->where('order_status', 'pending'),
                'shipped', 'dikirim' => $ordersQuery->where('order_status', 'shipped'),
                'delivered', 'selesai', 'diterima' => $ordersQuery->where('order_status', 'delivered'),
                'cancelled', 'dibatalkan' => $ordersQuery->where('order_status', 'cancelled'),
                'refunded' => $ordersQuery->where('payment_status', 'refunded'),
                default => null,
            };
        }

        $orders = $ordersQuery
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('partner.orders', compact('orders', 'search', 'status', 'paymentStatus', 'orderStatus'));
    }

    public function orderDetail($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items')
            ->findOrFail($id);

        return view('partner.order-detail', compact('order'));
    }

    public function checkPaymentStatus($order_code)
    {
        $order = Order::where('order_code', $order_code)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return redirect()->route('partner.orders')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order->payment_status === 'paid') {
            // Hapus produk di keranjang kalau sudah dibeli
            $orderProductIds = $order->items->pluck('product_id')->toArray();
            $this->cartService->removeProducts(Auth::id(), $orderProductIds);
            session()->forget('current_order_code');

            return redirect()->route('partner.order.detail', $order->id)
                ->with('success', 'Pembayaran sudah dikonfirmasi. Produk telah dihapus dari keranjang.');
        }

        return redirect()->route('payment.show', ['order_code' => $order->order_code])
            ->with('info', 'Pembayaran belum dikonfirmasi oleh admin. Silakan cek lagi nanti.');
    }

    public function cancelOrder(Request $request, $id)
    {
        $request->validate([
            'cancel_reason' => 'required|string|max:500',
        ]);

        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (in_array($order->order_status, ['shipped', 'delivered', 'cancelled'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah dalam pengiriman atau selesai.');
        }

        // KONDISI 1: Belum dibayar jadi bisa membatalkan langsung
        if ($order->payment_status === 'pending') {
            $order->order_status = 'cancelled';
            $order->payment_status = 'cancelled';
            $order->cancel_reason = $request->cancel_reason;
            $order->cancelled_at = now();
            $order->save();

            // Bersihkan cart produk yang sudah dibatalkan
            $this->removeProductsFromCart($order);

            return redirect()->route('partner.order.detail', $order->id)
                ->with('success', 'Pesanan berhasil dibatalkan.');
        }

        // KONDISI 2: Sudah dibayar, tapi belum dikirim jadi bisa mengajukan ke admin
        if ($order->payment_status === 'paid' && $order->order_status === 'pending') {
            $order->cancel_reason = $request->cancel_reason;
            $order->cancel_requested_at = now();
            $order->refund_status = 'requested';
            $order->save();

            return redirect()->route('partner.order.detail', $order->id)
                ->with('info', 'Permintaan pembatalan berhasil dikirim. Menunggu persetujuan admin.');
        }

        return back()->with('error', 'Status pesanan tidak memungkinkan untuk dibatalkan.');
    }

    private function removeProductsFromCart($order)
    {
        $orderProductIds = $order->items->pluck('product_id')->toArray();
        $this->cartService->removeProducts(Auth::id(), $orderProductIds);
        session()->forget('current_order_code');
    }

    public function dashboard()
    {
        $userId = Auth::id();

        // hitung statistik pesanan yang tampil di dashboard partner
        $totalOrders = Order::where('user_id', $userId)->count();
        $pendingPayment = Order::where('user_id', $userId)
            ->where('payment_status', 'pending')
            ->count();
        $processingOrders = Order::where('user_id', $userId)
            ->whereIn('order_status', ['pending', 'shipped'])
            ->count();

        $totalSpent = Order::where('user_id', $userId)
            ->where('payment_status', 'paid')
            ->sum('total');

        $recentOrders = Order::where('user_id', $userId)
            ->with('items')
            ->latest()
            ->take(5)
            ->get();


        return view('partner.dashboard', compact(
            'totalOrders',
            'pendingPayment',
            'processingOrders',
            'totalSpent',
            'recentOrders'
        ));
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
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'business_name' => 'required|string|max:150',
            'whatsapp_number' => 'required|string|max:20',
            'password' => 'nullable|min:8|confirmed', // Password opsional
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', //ini juga opsional buat fp partner
        ]);

        $avatarDisk = Storage::disk('avatars');
        $oldAvatar = $user->avatar;
        $newAvatar = null;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');

            // Nama file acak 40 karakter + ekstensi dari MIME file, bukan nama dari browser.
            $filename = $file->hashName();
            $storedPath = $file->storeAs('', $filename, 'avatars');

            if ($storedPath === false) {
                return back()->withInput()->with('error', 'Foto profil gagal disimpan. Silakan coba lagi.');
            }

            $newAvatar = basename($storedPath);
        }

        try {
            DB::transaction(function () use ($user, $request, $validated, $newAvatar) {
                if ($newAvatar !== null) {
                    $user->avatar = $newAvatar;
                }

                // Update tabel users (Nama & Password)
                $user->name = $validated['name'];
                if ($request->filled('password')) {
                    $user->password = Hash::make($validated['password']);
                }
                $user->save();

                // Update tabel partner (Data Bisnis), buat baru jika belum ada
                $partner = Partner::firstOrNew(['email' => $user->email]);
                $partner->nama_partner = $validated['business_name'];
                $partner->no_telepon = $validated['whatsapp_number'];
                // Kolom alamat & logo wajib terisi, form profil belum punya input-nya
                $partner->alamat = $partner->alamat ?: '-';
                $partner->logo = $partner->logo ?: '-';
                $partner->save();
            });
        } catch (\Throwable $e) {
            if ($newAvatar !== null) {
                $avatarDisk->delete($newAvatar);
            }

            throw $e;
        }

        // Hapus avatar lama setelah data baru tersimpan, dengan nama file yang sudah dibersihkan.
        if ($newAvatar !== null && $oldAvatar) {
            $oldFilename = basename((string) $oldAvatar);

            if ($oldFilename !== '' && $oldFilename !== '.' && $oldFilename !== '..' && $oldFilename !== $newAvatar) {
                $avatarDisk->delete($oldFilename);
            }
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}
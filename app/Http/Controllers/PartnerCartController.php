<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;;
use Illuminate\Http\Request;

class PartnerCartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        // Cari produk yang sudah ada di order paid milik user ini
        $paidProductIds = OrderItem::whereHas('order', function ($q) {
            $q->where('user_id', Auth::id())
                ->where('payment_status', 'paid');
        })->pluck('product_id')->toArray();

        // Filter cart: buang produk yang sudah paid
        foreach ($paidProductIds as $pid) {
            if (isset($cart[$pid])) {
                unset($cart[$pid]);
            }
        }
        session()->put('cart', $cart); // simpan perubahan

        // Hitung total
        $subtotal = 0;
        $totalPots = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalPots += $item['quantity'];
        }

        return view('cart.index', compact('cart', 'subtotal', 'totalPots'));
    }

    public function store(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Minimal pembelian grosir (misal 20)
        $minOrder = 20;

        // Jika produk sudah ada di keranjang, tambah jumlahnya
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $minOrder;
        } else {
            // Jika belum ada, buat baru
            $cart[$id] = [
                "name" => $product->name,
                "sku" => $product->sku,
                "quantity" => $minOrder,
                "price" => $product->price,
                "image" => "images/anggrek-putih.png"
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        if ($id && $request->quantity) {
            $cart = session()->get('cart');
            $cart[$id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return response()->json(['success' => true]);
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $cart = session()->get('cart');
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        }
    }

    private function cartData(Request $request): array
    {
        $cart = $request->session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = collect();
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);
            if (!$product) {
                continue;
            }

            $lineTotal = (float) $product->price * $quantity;
            $subtotal += $lineTotal;
            $items->push(compact('product', 'quantity', 'lineTotal'));
        }

        return compact('items', 'subtotal');
    }

    // public function buyNow(Request $request, $productId)
    // {
    //     $product = \App\Models\Product::where('status', 'aktif')->findOrFail($productId);
    //     $qty = max((int) $request->input('qty', 20), 20);

    //     session([
    //         'buy_now' => [
    //             'product_id' => $product->id,
    //             'name' => $product->name,
    //             'sku' => $product->sku ?? null,
    //             'price' => $product->price,
    //             'qty' => $qty,
    //             'subtotal' => $product->price * $qty,
    //         ]
    //     ]);

    //     return redirect()->route('checkout', ['mode' => 'buy_now']);
    // }
}
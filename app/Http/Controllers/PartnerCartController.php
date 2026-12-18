<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerCartController extends Controller
{
    public function __construct(private CartService $cartService)
    {
    }

    public function index()
    {
        $userId = Auth::id();

        // Cari produk yang sudah ada di order paid milik user ini
        $paidProductIds = OrderItem::whereHas('order', function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->where('payment_status', 'paid');
        })->pluck('product_id')->toArray();

        // Buang produk yang sudah dibayar dari keranjang
        if ($paidProductIds !== []) {
            $this->cartService->removeProducts($userId, $paidProductIds);
        }

        $cart = $this->cartService->items($userId);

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
        $userId = Auth::id();
        $minOrder = CartService::MIN_QUANTITY;
        $currentQty = $this->cartService->quantityFor($userId, $product->id);
        $newQty = $currentQty + $minOrder;

        // Jangan izinkan jumlah di keranjang melebihi stok produk
        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', 'Stok ' . $product->name . ' tidak cukup. Tersedia ' . $product->stock . ' pot.');
        }

        $this->cartService->put($userId, $product, $newQty);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        $userId = Auth::id();
        $productId = (int) $id;
        $quantity = (int) $request->quantity;

        if (! $product || ! $this->cartService->has($userId, $productId)) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan di keranjang.'], 404);
        }

        if ($quantity < CartService::MIN_QUANTITY) {
            return response()->json(['success' => false, 'message' => 'Minimal pembelian adalah ' . CartService::MIN_QUANTITY . ' pot.'], 422);
        }

        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Stok ' . $product->name . ' tidak cukup. Tersedia ' . $product->stock . ' pot.',
            ], 422);
        }

        $this->cartService->updateQuantity($userId, $productId, $quantity);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        if ($id) {
            $this->cartService->remove(Auth::id(), (int) $id);

            return redirect()->back()->with('success', 'Produk berhasil dihapus!');
        }

        return redirect()->back();
    }
}

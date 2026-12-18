<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartService
{
    public const MIN_QUANTITY = 20;

    /**
     * Ambil isi keranjang user yang sedang login.
     *
     * Data utama disimpan di tabel cart_items. Fallback ke session dipertahankan
     * agar keranjang lama (sebelum migrasi) dan alur pembayaran yang masih
     * menyimpan cart di session tetap berjalan.
     *
     * @return array<int, array{name: string, sku: ?string, quantity: int, price: int|float, image: string}>
     */
    public function items(?int $userId = null): array
    {
        $userId = $userId ?? Auth::id();

        if (! $userId) {
            return $this->sessionItems();
        }

        $items = CartItem::query()
            ->where('user_id', $userId)
            ->with('product')
            ->orderBy('id')
            ->get()
            ->filter(fn (CartItem $cartItem) => $cartItem->product !== null)
            ->mapWithKeys(function (CartItem $cartItem) {
                $product = $cartItem->product;

                return [
                    $product->id => [
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'quantity' => (int) $cartItem->quantity,
                        'price' => $product->price,
                        'image' => $this->imagePath($product),
                    ],
                ];
            })
            ->all();

        if ($items !== []) {
            return $items;
        }

        return $this->sessionItems();
    }

    public function quantityFor(int $userId, int $productId): int
    {
        $quantity = CartItem::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->value('quantity');

        if ($quantity !== null) {
            return (int) $quantity;
        }

        $sessionCart = $this->sessionItems();

        return isset($sessionCart[$productId]['quantity'])
            ? (int) $sessionCart[$productId]['quantity']
            : 0;
    }

    public function has(int $userId, int $productId): bool
    {
        if (CartItem::query()->where('user_id', $userId)->where('product_id', $productId)->exists()) {
            return true;
        }

        return array_key_exists($productId, $this->sessionItems());
    }

    public function put(int $userId, Product $product, int $quantity): CartItem
    {
        $cartItem = CartItem::updateOrCreate(
            [
                'user_id' => $userId,
                'product_id' => $product->id,
            ],
            [
                'quantity' => $quantity,
            ]
        );

        // Database menjadi sumber utama untuk user login.
        session()->forget('cart');

        return $cartItem;
    }

    public function replaceWith(int $userId, Product $product, int $quantity): CartItem
    {
        $cartItem = DB::transaction(function () use ($userId, $product, $quantity) {
            CartItem::query()->where('user_id', $userId)->delete();

            return CartItem::create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        });

        session()->forget('cart');

        return $cartItem;
    }

    public function updateQuantity(int $userId, int $productId, int $quantity): bool
    {
        $updated = CartItem::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->update(['quantity' => $quantity]);

        if ($updated > 0) {
            return true;
        }

        // Fallback untuk cart legacy yang masih tersimpan di session.
        $sessionCart = $this->sessionItems();
        if (array_key_exists($productId, $sessionCart)) {
            $sessionCart[$productId]['quantity'] = $quantity;
            session()->put('cart', $sessionCart);

            return true;
        }

        return false;
    }

    public function remove(int $userId, int $productId): void
    {
        CartItem::query()
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();

        $sessionCart = $this->sessionItems();
        if (array_key_exists($productId, $sessionCart)) {
            unset($sessionCart[$productId]);
            session()->put('cart', $sessionCart);
        }
    }

    /**
     * @param  array<int, int|string|null>  $productIds
     */
    public function removeProducts(int $userId, array $productIds): void
    {
        $productIds = array_values(array_unique(array_filter(array_map('intval', $productIds))));
        if ($productIds === []) {
            return;
        }

        CartItem::query()
            ->where('user_id', $userId)
            ->whereIn('product_id', $productIds)
            ->delete();

        $sessionCart = $this->sessionItems();
        foreach ($productIds as $productId) {
            unset($sessionCart[$productId]);
        }
        session()->put('cart', $sessionCart);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function sessionItems(): array
    {
        $cart = session()->get('cart', []);

        return is_array($cart) ? $cart : [];
    }

    private function imagePath(Product $product): string
    {
        if (! $product->image) {
            return 'images/anggrek-putih.png';
        }

        return str_contains($product->image, '/')
            ? ltrim($product->image, '/')
            : 'images/' . $product->image;
    }
}

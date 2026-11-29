<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Cari item keranjang yang benar-benar milik user yang sedang login.
     */
    private function findOwnedCartItem(Request $request, $id)
    {
        $user = $request->user();
        $customer = Customer::firstOrCreate(['user_id' => $user->id]);

        return CartItem::with('product')
            ->whereHas('cart', fn ($query) => $query->where('customer_id', $customer->id))
            ->find($id);
    }

    // 1. LIHAT ISI KERANJANG
    public function index(Request $request)
    {
        $user = $request->user();
        $customer = Customer::firstOrCreate(['user_id' => $user->id]);

        // Ambil keranjang beserta item, detail produk, toko, dan gambarnya
        $cart = Cart::with(['cartItems.product.images', 'cartItems.product.seller'])
                    ->where('customer_id', $customer->id)
                    ->first();

        // Jika keranjang masih kosong atau belum pernah dibuat
        if (!$cart || $cart->cartItems->isEmpty()) {
            return $this->successResponse([], 'Keranjang belanja masih kosong.');
        }

        // Kelompokkan item per toko agar aplikasi tahu asal produknya
        $cart->setAttribute('stores', $cart->cartItems
            ->groupBy(fn ($item) => $item->product->seller_id ?? 0)
            ->map(function ($items, $sellerId) {
                $seller = $items->first()->product->seller;
                $selectedItems = $items->filter(fn ($item) => (bool) $item->is_selected);

                return [
                    'seller_id' => $sellerId,
                    'store_name' => $seller->store_name ?? 'Toko Dekor',
                    'store_image' => $seller->store_image ?? null,
                    'items' => $items->values(),
                    'selected_subtotal' => $selectedItems->sum(
                        fn ($item) => $item->product->price * $item->quantity
                    ),
                ];
            })
            ->values());

        return $this->successResponse($cart, 'Data keranjang berhasil diambil.');
    }

    // 2. TAMBAH BARANG KE KERANJANG
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1'
        ]);

        $user = $request->user();
        $customer = Customer::firstOrCreate(['user_id' => $user->id]);

        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1; // Default beli 1 kalau Flutter tidak ngirim quantity

        // Cek stok produk
        $product = Product::find($productId);
        if (!$product) {
            return $this->errorResponse('Produk tidak ditemukan.', 404);
        }
        if ((int) $product->stock <= 0) {
            return $this->errorResponse('Stok produk habis.', 400);
        }

        // Cari keranjang customer ini, kalau belum ada, buatkan baru
        $cart = Cart::firstOrCreate([
            'customer_id' => $customer->id
        ]);

        // Cek apakah barang ini sudah ada di keranjang sebelumnya
        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $productId)
                            ->first();

        $existingQty = $cartItem ? (int) $cartItem->quantity : 0;

        if ($existingQty + (int) $quantity > (int) $product->stock) {
            $remaining = max(0, (int) $product->stock - $existingQty);
            $message = $remaining > 0
                ? "Stok tidak mencukupi. Tersisa {$remaining} unit."
                : 'Jumlah barang di keranjang sudah mencapai batas stok.';
            return $this->errorResponse($message, 400);
        }

        if ($cartItem) {
            // Kalau sudah ada, tambahkan aja jumlahnya (quantity)
            $cartItem->increment('quantity', $quantity);
            $cartItem->update(['is_selected' => true]);
        } else {
            // Satu transaksi hanya untuk satu toko: item baru melepas pilihan toko lain.
            CartItem::where('cart_id', $cart->id)
                ->where('is_selected', true)
                ->whereHas('product', fn ($q) => $q->where('seller_id', '!=', $product->seller_id))
                ->update(['is_selected' => false]);

            // Kalau belum ada, bikin item baru
            CartItem::create([
                'cart_id'     => $cart->id,
                'product_id'  => $productId,
                'quantity'    => $quantity,
                'is_selected' => true
            ]);
        }

        return $this->successResponse(null, 'Barang berhasil ditambahkan ke keranjang.', 201);
    }

    // 3. UPDATE JUMLAH BARANG
    public function updateCartItem(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        
        $cartItem = $this->findOwnedCartItem($request, $id);
        if (!$cartItem) return $this->errorResponse('Barang tidak ditemukan.', 404);

        $stock = (int) ($cartItem->product->stock ?? 0);
        if ((int) $request->quantity > $stock) {
            return $this->errorResponse("Stok tidak mencukupi. Tersisa {$stock} unit.", 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);
        return $this->successResponse($cartItem, 'Jumlah barang diperbarui.');
    }

    // 4. HAPUS BARANG DARI KERANJANG
    public function removeCartItem(Request $request, $id)
    {
        $cartItem = $this->findOwnedCartItem($request, $id);

        if (!$cartItem) {
            return $this->errorResponse('Barang tidak ditemukan di keranjang.', 404);
        }

        $cartItem->delete();
        return $this->successResponse(null, 'Barang berhasil dihapus dari keranjang.');
    }

    // 5. TOGGLE SELECTION
    public function toggleSelection(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|exists:cart_items,id',
            'is_selected' => 'required|boolean'
        ]);

        $cartItem = $this->findOwnedCartItem($request, $request->cart_item_id);

        if (!$cartItem) {
            return $this->errorResponse('Barang tidak ditemukan di keranjang.', 404);
        }

        if ($request->is_selected && (int) ($cartItem->product->stock ?? 0) <= 0) {
            return $this->errorResponse('Produk sedang habis dan tidak dapat dipilih.', 400);
        }

        // Satu transaksi hanya untuk satu toko: pilih item baru melepas toko sebelumnya.
        if ($request->boolean('is_selected')) {
            $sellerId = $cartItem->product->seller_id ?? null;

            CartItem::where('cart_id', $cartItem->cart_id)
                ->where('id', '!=', $cartItem->id)
                ->whereHas('product', fn ($q) => $q->where('seller_id', '!=', $sellerId))
                ->update(['is_selected' => false]);
        }

        $cartItem->update(['is_selected' => (bool) $request->is_selected]);

        return $this->successResponse($cartItem, 'Status seleksi diperbarui.');
    }

    // 6. PILIH / BATAL PILIH SEMUA
    public function toggleAllSelection(Request $request)
    {
        $request->validate([
            'is_selected' => 'required|boolean',
            'seller_id' => 'nullable|integer',
        ]);

        $user = $request->user();
        $customer = Customer::firstOrCreate(['user_id' => $user->id]);
        $cart = Cart::with('cartItems.product')->where('customer_id', $customer->id)->first();

        if (!$cart) {
            return $this->errorResponse('Keranjang belanja masih kosong.', 404);
        }

        $sellerId = $request->input('seller_id');

        // Satu transaksi hanya untuk satu toko: memilih satu toko melepas toko lain.
        if ($request->boolean('is_selected') && $request->filled('seller_id')) {
            $cart->cartItems()
                ->whereHas('product', fn ($q) => $q->where('seller_id', '!=', $sellerId))
                ->update(['is_selected' => false]);
        }

        $items = $cart->cartItems
            ->when($request->filled('seller_id'), function ($items) use ($sellerId) {
                return $items->filter(fn ($item) => (int) ($item->product->seller_id ?? 0) === (int) $sellerId);
            });

        if ($request->boolean('is_selected')) {
            foreach ($items as $item) {
                if ((int) ($item->product->stock ?? 0) > 0) {
                    $item->update(['is_selected' => true]);
                }
            }
        } else {
            foreach ($items as $item) {
                $item->update(['is_selected' => false]);
            }
        }

        return $this->successResponse($cart->fresh('cartItems.product.images'), 'Status seleksi semua barang diperbarui.');
    }
}
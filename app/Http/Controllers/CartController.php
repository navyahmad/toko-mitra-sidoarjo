<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function getCart(): array
    {
        return session()->get('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session()->put('cart', $cart);
        if (auth()->check()) {
            auth()->user()->update(['cart' => $cart]);
        }
    }

    private function clearCart(): void
    {
        session()->forget('cart');
        if (auth()->check()) {
            auth()->user()->update(['cart' => null]);
        }
    }

    // Halaman keranjang
    public function index()
    {
        $cart = $this->getCart();

        if (empty($cart)) {
            return view('cart.index', ['cartItems' => [], 'subtotal' => 0]);
        }

        $productIds  = array_keys($cart);
        $products    = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $cartItems = [];
        $subtotal  = 0;

        foreach ($cart as $productId => $qty) {
            if (!isset($products[$productId])) continue;

            $product     = $products[$productId];
            $lineTotal   = $product->price * $qty;
            $subtotal   += $lineTotal;

            $cartItems[] = [
                'product'    => $product,
                'qty'        => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    // Tambah produk
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $productId = (int) $request->product_id;
        $qty       = (int) ($request->quantity ?? 1);

        $product = Product::findOrFail($productId);

        if (!$product->is_active) {
            return redirect()->back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        $cart = $this->getCart();

        $currentQty = $cart[$productId] ?? 0;
        $newQty     = $currentQty + $qty;

        if ($newQty > $product->stock) {
            return redirect()->back()->with('error', "Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock} pcs.");
        }

        $cart[$productId] = $newQty;
        $this->saveCart($cart);

        return redirect()->back()->with('cart_success', "'{$product->name}' berhasil ditambahkan ke keranjang!");
    }

    // Beli sekarang
    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $productId = (int) $request->product_id;
        $qty       = (int) ($request->quantity ?? 1);

        $product = Product::findOrFail($productId);

        if (!$product->is_active) {
            return redirect()->back()->with('error', 'Produk ini sudah tidak tersedia.');
        }

        if ($qty > $product->stock) {
            return redirect()->back()->with('error', "Stok {$product->name} tidak mencukupi. Tersedia: {$product->stock} pcs.");
        }

        $cart = [$productId => $qty];
        $this->saveCart($cart);

        return redirect()->route('checkout.index');
    }

    // Kuantitas item
    public function update(Request $request, int $productId)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $qty     = (int) $request->quantity;
        $product = Product::findOrFail($productId);

        if ($qty > $product->stock) {
            return redirect()->back()->with('error', "Stok maksimal {$product->stock} pcs.");
        }

        $cart = $this->getCart();

        if (!isset($cart[$productId])) {
            return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $cart[$productId] = $qty;
        $this->saveCart($cart);

        return redirect()->route('cart.index')->with('success', 'Kuantitas berhasil diperbarui.');
    }

    // Hapus item
    public function destroy(int $id)
    {
        $cart = $this->getCart();
        unset($cart[$id]);
        $this->saveCart($cart);

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    // Kosongkan keranjang
    public function clear()
    {
        $this->clearCart();
        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();

        $items = $cart->items()
            ->with('product')
            ->get();

        $cartItems = [];
        $subtotal = 0;
        $totalQty = 0;

        foreach ($items as $it) {
            if (!$it->product) continue;

            $price = (int) $it->product->price;
            $qty   = (int) $it->quantity;

            $lineSubtotal = $price * $qty;

            $cartItems[$it->product_id] = [
                'name'     => $it->product->name,
                'price'    => $price,
                'image'    => $it->product->image ?? null,
                'stock'    => $it->product->stock ?? null,
                'quantity' => $qty,
            ];

            $subtotal += $lineSubtotal;
            $totalQty += $qty;
        }

        return view('cart.index', [
            'cartItems' => $cartItems,
            'summary' => [
                'count'    => $totalQty,
                'subtotal' => $subtotal,
                'total'    => $subtotal, // cart belum include ongkir (di checkout bisa)
            ],
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $cart = $this->getOrCreateCart();

        $qty = (int) $request->input('qty', 1);
        if ($qty < 1) $qty = 1;

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity += $qty;
            $item->save();
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $qty,
            ]);
        }

        // ✅ FIX UTAMA: jangan redirect ke /cart
        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function updateQty(Request $request, Product $product)
    {
        $cart = $this->getOrCreateCart();

        $qty = (int) $request->input('qty', 1);
        if ($qty < 1) $qty = 1;

        $item = $cart->items()->where('product_id', $product->id)->first();

        if (!$item) {
            $item = $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $qty,
            ]);
        } else {
            $item->quantity = $qty;
            $item->save();
        }

        $items = $cart->items()->with('product')->get();
        $subtotal = 0;
        $totalQty = 0;

        foreach ($items as $it) {
            if (!$it->product) continue;
            $subtotal += ((int)$it->product->price) * ((int)$it->quantity);
            $totalQty += (int)$it->quantity;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'qty' => $item->quantity,
                'summary' => [
                    'count' => $totalQty,
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                ],
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function remove($id)
    {
        $cart = $this->getOrCreateCart();

        $cart->items()->where('product_id', $id)->delete();

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->delete();

        return redirect()->route('cart.index')->with('success', 'Keranjang dikosongkan.');
    }

    private function getOrCreateCart(): Cart
    {
        $userId = Auth::id();

        if (!$userId) {
            abort(403, 'Silakan login dulu.');
        }

        return Cart::firstOrCreate(['user_id' => $userId]);
    }
}

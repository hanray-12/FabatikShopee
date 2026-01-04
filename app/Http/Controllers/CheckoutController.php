<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        if (!$userId) {
            abort(403, 'Silakan login dulu.');
        }

        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $cartItems = [];
        $subtotal = 0;
        $totalQty = 0;

        foreach ($items as $it) {
            if (!$it->product) continue;

            $price = (float) $it->product->price;
            $qty   = (int) $it->quantity;

            $subtotal += ($price * $qty);
            $totalQty += $qty;

            $cartItems[$it->product_id] = [
                'name' => $it->product->name,
                'price' => $price,
                'quantity' => $qty,
                'image' => $it->product->image ?? null,
            ];
        }

        if ($totalQty <= 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $shipping = 15000;
        $grandTotal = $subtotal + $shipping;

        return view('checkout.index', [
            'cartItems' => $cartItems,
            'summary' => [
                'count' => $totalQty,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $grandTotal,
            ],
        ]);
    }

    public function process(Request $request)
    {
        $userId = Auth::id();
        if (!$userId) {
            abort(403, 'Silakan login dulu.');
        }

        $cart = Cart::where('user_id', $userId)->first();

        if (!$cart) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        $order = DB::transaction(function () use ($userId, $cart, $items) {

            $total = 0;

            foreach ($items as $it) {
                if (!$it->product) continue;
                $total += ((float)$it->product->price * (int)$it->quantity);
            }

            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending',
                'total_price' => $total,
            ]);

            foreach ($items as $it) {
                if (!$it->product) continue;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $it->product->id,
                    'price' => (float) $it->product->price,
                    'quantity' => (int) $it->quantity,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('cart.index')
            ->with('success', '✅ Checkout berhasil! Order #' . $order->id . ' sudah masuk sistem.');
    }
}

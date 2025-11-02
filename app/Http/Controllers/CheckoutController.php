<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('home')->with('error', 'Cart is empty');

        $items = [];
        $total = 0;
        foreach ($cart as $productId => $entry) {
            $product = Product::find($productId);
            if (!$product) continue;
            $quantity = $entry['quantity'];
            $subtotal = $product->price * $quantity;
            $items[] = compact('product', 'quantity', 'subtotal');
            $total += $subtotal;
        }

        return view('checkout.index', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:1000'
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) return back()->with('error', 'Cart empty');

        DB::beginTransaction();
        try {
            $total = 0;
            foreach ($cart as $pid => $entry) {
                $p = Product::find($pid);
                if (!$p) continue;
                $total += $p->price * $entry['quantity'];
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total' => $total,
                'shipping_address' => ['text' => $request->address],
            ]);

            foreach ($cart as $pid => $entry) {
                $p = Product::find($pid);
                if (!$p) continue;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'quantity' => $entry['quantity'],
                    'price' => $p->price,
                ]);

                // optional: reduce stock
                if ($p->stock >= $entry['quantity']) {
                    $p->stock -= $entry['quantity'];
                    $p->save();
                }
            }

            // clear cart
            session()->forget('cart');

            DB::commit();

            // Payment stub: in real app redirect to payment gateway here
            return redirect()->route('home')->with('success', "Order #{$order->id} placed. Implement payment to complete.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Could not place order. ' . $e->getMessage());
        }
    }
}

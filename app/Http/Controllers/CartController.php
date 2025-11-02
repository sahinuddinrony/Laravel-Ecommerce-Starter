<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected function getCart()
    {
        return session()->get('cart', []);
    }

    protected function saveCart($cart)
    {
        session()->put('cart', $cart);
    }

    public function index()
    {
        $cart = $this->getCart();
        $products = collect($cart)->map(function ($item, $id) {
            $product = Product::find($id);
            if (!$product) return null;
            return array_merge($item, [
                'product' => $product
            ]);
        })->filter();
        return view('cart.index', ['items' => $products]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        $productId = $request->product_id;
        $qty = $request->qty;

        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $qty;
        } else {
            $cart[$productId] = ['quantity' => $qty];
        }

        $this->saveCart($cart);

        return back()->with('success', 'Product added to cart');
    }

    public function update(Request $request)
    {
        $request->validate([
            'items' => 'required|array'
        ]);

        $cart = [];
        foreach ($request->items as $productId => $quantity) {
            $cart[$productId] = ['quantity' => max(1, (int)$quantity)];
        }
        $this->saveCart($cart);

        return back()->with('success', 'Cart updated');
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required|integer']);
        $cart = $this->getCart();
        unset($cart[$request->product_id]);
        $this->saveCart($cart);
        return back()->with('success', 'Removed');
    }
}

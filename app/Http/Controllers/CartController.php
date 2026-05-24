<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Standard shipping rules
        $shipping = $subtotal > 0 ? ($subtotal > 150 ? 0.00 : 15.00) : 0.00;
        $total = $subtotal + $shipping;

        return view('cart', compact('cart', 'subtotal', 'shipping', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = intval($request->input('quantity', 1));

        if ($quantity < 1) {
            return back()->with('error', 'Quantity must be at least 1.');
        }

        // Check stock availability
        if ($product->stock < $quantity) {
            return back()->with('error', "Only {$product->stock} units left in stock.");
        }

        $cart = session()->get('cart', []);

        // If product already in cart, check cumulative stock
        if (isset($cart[$id])) {
            $newQuantity = $cart[$id]['quantity'] + $quantity;
            if ($product->stock < $newQuantity) {
                return back()->with('error', "Cannot add more. Max stock available is {$product->stock}. Already have {$cart[$id]['quantity']} in your cart.");
            }
            $cart[$id]['quantity'] = $newQuantity;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image_path' => $product->image_path,
                'slug' => $product->slug,
                'shop_name' => $product->seller->shop_name ?? 'Marketplace Seller',
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "{$product->name} added to cart!");
    }

    public function update(Request $request, $id)
    {
        $quantity = intval($request->input('quantity'));
        $product = Product::findOrFail($id);

        if ($quantity < 1) {
            return $this->remove($id);
        }

        // Check stock availability
        if ($product->stock < $quantity) {
            return back()->with('error', "Only {$product->stock} units available in stock.");
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
        }

        return redirect()->route('cart.index')->with('error', 'Item not found.');
    }
}

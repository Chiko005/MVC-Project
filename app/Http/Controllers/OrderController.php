<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $shipping = $subtotal > 150 ? 0.00 : 15.00;
        $total = $subtotal + $shipping;

        return view('checkout', compact('cart', 'subtotal', 'shipping', 'total'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10',
            'payment_method' => 'required|in:cod,card',
            'card_name' => 'required_if:payment_method,card|nullable|string',
            'card_number' => 'required_if:payment_method,card|nullable|numeric',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Validate stock for all products first before saving anything
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if (!$product || $product->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with('error', "Sorry! The item '{$item['name']}' has run out of stock. Please adjust your cart.");
            }
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $shipping = $subtotal > 150 ? 0.00 : 15.00;
            $total = $subtotal + $shipping;

            // 1. Create the base Order
            $order = Order::create([
                'customer_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->input('shipping_address'),
                'payment_method' => $request->input('payment_method'),
                'payment_status' => $request->input('payment_method') === 'card' ? 'paid' : 'pending',
                'tracking_number' => 'TRK-' . strtoupper(Str::random(10)),
            ]);

            // 2. Loop and split into Order Items (capturing seller_id and reducing stock!)
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                
                // Deduct stock
                $product->stock -= $item['quantity'];
                $product->save();

                // Create Order Item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'status' => 'pending',
                ]);
            }

            DB::commit();

            // Clear session cart
            session()->forget('cart');

            return redirect()->route('customer.dashboard')->with('success', 'Order placed successfully! Track your items below.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Order placement failed: ' . $e->getMessage())->withInput();
        }
    }

    public function dashboard()
    {
        $orders = Order::where('customer_id', auth()->id())
            ->with(['items.product.seller'])
            ->latest()
            ->get();

        return view('customer.dashboard', compact('orders'));
    }

    public function orderDetails($id)
    {
        $order = Order::where('customer_id', auth()->id())
            ->where('id', $id)
            ->with(['items.product.seller'])
            ->firstOrFail();

        return view('customer.order_detail', compact('order'));
    }

    public function storeReview(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
        ]);

        // Optional: check if customer actually bought the product
        $hasPurchased = OrderItem::where('product_id', $productId)
            ->whereHas('order', function ($q) {
                $q->where('customer_id', auth()->id());
            })->exists();

        if (!$hasPurchased) {
            return back()->with('error', 'You can only review products you have purchased.');
        }

        // Check if already reviewed
        $alreadyReviewed = Review::where('product_id', $productId)
            ->where('customer_id', auth()->id())
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        Review::create([
            'product_id' => $productId,
            'customer_id' => auth()->id(),
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return back()->with('success', 'Thank you for your valuable feedback!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function pendingLanding()
    {
        if (auth()->user()->is_approved) {
            return redirect()->route('seller.dashboard');
        }
        return view('seller.pending');
    }

    public function dashboard()
    {
        $sellerId = auth()->id();

        // 1. Calculate Seller Specific Stats

        // Fallback calculation for DB raw sum
        $orderItems = OrderItem::where('seller_id', $sellerId)->get();
        $totalSales = 0;
        $deliveredSales = 0;
        $pendingOrdersCount = 0;

        foreach ($orderItems as $item) {
            if ($item->status === 'delivered') {
                $deliveredSales += $item->price * $item->quantity;
            }
            if ($item->status === 'pending' || $item->status === 'processing') {
                $pendingOrdersCount++;
            }
        }

        $productsCount = Product::where('seller_id', $sellerId)->count();
        
        $lowStockCount = Product::where('seller_id', $sellerId)
            ->where('stock', '<', 5)
            ->count();

        // Eager load incoming order items
        $incomingItems = OrderItem::where('seller_id', $sellerId)
            ->with(['order.customer', 'product'])
            ->latest()
            ->get();

        // List seller's products
        $products = Product::where('seller_id', $sellerId)
            ->with('category')
            ->latest()
            ->get();

        return view('seller.dashboard', compact(
            'deliveredSales',
            'productsCount',
            'lowStockCount',
            'pendingOrdersCount',
            'incomingItems',
            'products'
        ));
    }

    public function productsIndex()
    {
        $products = Product::where('seller_id', auth()->id())->with('category')->latest()->get();
        return view('seller.products.index', compact('products'));
    }

    public function productsCreate()
    {
        $categories = Category::all();
        return view('seller.products.create', compact('categories'));
    }

    public function productsStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string|min:10',
            'image_url' => 'nullable|url|max:1000',
        ]);

        Product::create([
            'seller_id' => auth()->id(),
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . rand(100, 999),
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => $data['image_url'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('seller.dashboard')->with('success', 'Product listed successfully!');
    }

    public function productsEdit($id)
    {
        $product = Product::where('seller_id', auth()->id())->findOrFail($id);
        $categories = Category::all();
        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function productsUpdate(Request $request, $id)
    {
        $product = Product::where('seller_id', auth()->id())->findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string|min:10',
            'image_url' => 'nullable|url|max:1000',
            'is_active' => 'required|boolean',
        ]);

        $product->update([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image_path' => $data['image_url'] ?? $product->image_path,
            'is_active' => $data['is_active'],
        ]);

        return redirect()->route('seller.dashboard')->with('success', 'Product updated successfully!');
    }

    public function productsDelete($id)
    {
        $product = Product::where('seller_id', auth()->id())->findOrFail($id);
        $product->delete();

        return redirect()->route('seller.dashboard')->with('success', 'Product deleted successfully!');
    }

    public function updateOrderItemStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $item = OrderItem::where('seller_id', auth()->id())->findOrFail($id);
        $item->status = $request->input('status');
        $item->save();

        // Architectural Feature: Check and update parent order status dynamically!
        $parentOrder = $item->order;
        $siblings = $parentOrder->items;

        $allDelivered = true;
        $allCancelled = true;
        $anyProcessing = false;

        foreach ($siblings as $sibling) {
            if ($sibling->status !== 'delivered') {
                $allDelivered = false;
            }
            if ($sibling->status !== 'cancelled') {
                $allCancelled = false;
            }
            if ($sibling->status === 'processing' || $sibling->status === 'shipped') {
                $anyProcessing = true;
            }
        }

        if ($allDelivered) {
            $parentOrder->status = 'completed';
            $parentOrder->payment_status = 'paid'; // COD orders are marked as paid once delivered
        } elseif ($allCancelled) {
            $parentOrder->status = 'cancelled';
        } elseif ($anyProcessing) {
            $parentOrder->status = 'processing';
        }
        $parentOrder->save();

        return redirect()->route('seller.dashboard')->with('success', "Item #{$item->id} marked as " . ucfirst($item->status));
    }
}

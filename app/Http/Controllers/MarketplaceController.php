<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        
        // Base query: only active products from approved sellers!
        $query = Product::where('is_active', true)
            ->whereHas('seller', function ($q) {
                $q->where('is_approved', true);
            });

        // Search filter
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter (slug or id)
        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Price range filters
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        $products = $query->with(['category', 'seller', 'reviews'])->latest()->get();

        return view('home', compact('products', 'categories'));
    }

    public function showProduct($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->whereHas('seller', function ($q) {
                $q->where('is_approved', true);
            })
            ->with(['category', 'seller', 'reviews.customer'])
            ->firstOrFail();

        $averageRating = $product->averageRating();
        
        // Get related products in the same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->whereHas('seller', function ($q) {
                $q->where('is_approved', true);
            })
            ->limit(4)
            ->get();

        return view('product', compact('product', 'averageRating', 'relatedProducts'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Calculate Platform Stats
        $totalSales = Order::where('status', 'completed')->sum('total_amount');
        $totalOrdersCount = Order::count();
        $sellersCount = User::where('role', 'seller')->count();
        $approvedSellersCount = User::where('role', 'seller')->where('is_approved', true)->count();
        $pendingSellersCount = User::where('role', 'seller')->where('is_approved', false)->count();
        $customersCount = User::where('role', 'customer')->count();

        // 2. Fetch Lists
        $pendingSellers = User::where('role', 'seller')->where('is_approved', false)->latest()->get();
        $approvedSellers = User::where('role', 'seller')->where('is_approved', true)->latest()->get();
        $categories = Category::withCount('products')->get();
        $recentOrders = Order::with('customer')->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrdersCount',
            'sellersCount',
            'approvedSellersCount',
            'pendingSellersCount',
            'customersCount',
            'pendingSellers',
            'approvedSellers',
            'categories',
            'recentOrders'
        ));
    }

    public function approveSeller($id)
    {
        $seller = User::where('role', 'seller')->findOrFail($id);
        $seller->is_approved = true;
        $seller->save();

        return redirect()->route('admin.dashboard')->with('success', "Vendor account '{$seller->shop_name}' has been approved and activated!");
    }

    public function rejectSeller($id)
    {
        $seller = User::where('role', 'seller')->findOrFail($id);
        $shopName = $seller->shop_name;
        $seller->delete(); // Delete rejected registration in this sandbox

        return redirect()->route('admin.dashboard')->with('success', "Vendor registration for '{$shopName}' was rejected and removed.");
    }

    public function categoriesIndex()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', "New category '{$data['name']}' created successfully!");
    }

    public function categoriesUpdate(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Category updated successfully.');
    }

    public function categoriesDelete($id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.dashboard')->with('success', "Category '{$name}' deleted successfully.");
    }
}

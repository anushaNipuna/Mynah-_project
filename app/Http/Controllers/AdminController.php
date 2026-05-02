<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'productCount' => Product::count(),
            'orderCount' => Order::count(),
            'cartCount' => Cart::count(),
            'latestCategories' => Category::latest()->limit(5)->get(),
            'latestProducts' => Product::with('category')->latest()->limit(5)->get(),
            'latestOrders' => Order::with('user')->latest()->limit(5)->get(),
        ]);
    }
}

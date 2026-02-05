<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch data to show in our dashboard tables
        $products = Product::with('category')->latest()->take(5)->get();
        $categories = Category::withCount('products')->get();
        $customers = Customer::latest()->take(5)->get();
        $orders = Order::with('customer')->latest()->take(5)->get();

        // Send the data to the resources/views/dashboard.blade.php
        return view('dashboard', compact('products', 'categories', 'customers', 'orders'));
    }
}

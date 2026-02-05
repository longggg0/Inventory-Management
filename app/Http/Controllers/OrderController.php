<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        // 'with' tells Laravel to grab the customer data at the same time
        $orders = Order::with('customer')->latest()->paginate(15);

        return view('orders.index', compact('orders'));
    }
    public function create()
{
    $customers = Customer::all();
    $products = Product::where('stock_quantity', '>', 0)->get();
    return view('orders.create', compact('customers', 'products'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:1',
    ]);

    $product = Product::find($request->product_id);

    // Business Logic: Check stock
    if ($product->stock_quantity < $request->quantity) {
        return back()->withErrors(['quantity' => 'Not enough stock!']);
    }

    // Create the Order
    Order::create([
        'order_number' => 'ORD-' . strtoupper(Str::random(8)),
        'customer_id' => $request->customer_id,
        'product_id' => $request->product_id,
        'quantity' => $request->quantity,
        'total_amount' => $product->price * $request->quantity,
        'status' => 'completed',
    ]);

    // Inventory Logic: Reduce Stock
    $product->decrement('stock_quantity', $request->quantity);

    return redirect()->route('orders.index')->with('success', 'Sale completed! Stock updated.');
}
}

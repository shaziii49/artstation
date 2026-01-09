<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Show all orders for logged-in user
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->latest()
            ->get();

        return view('orders_index', compact('orders'));
    }

    // Show single order details
    public function show($orderId)
    {
        $order = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->findOrFail($orderId);

        return view('orders_show', compact('order'));
    }
}

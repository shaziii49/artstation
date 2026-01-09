<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // Show all orders
    public function index(Request $request)
    {
        $query = Order::with('user', 'items.product');

        // Filter by status if selected
        if ($request->status && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search by order ID or customer name
        if ($request->search && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('id', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', function($q2) use ($request) {
                        $q2->where('name', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $orders = $query->latest()->get();

        return view('orders_admin_index', compact('orders'));
    }

    // Show single order details
    public function show($orderId)
    {
        $order = Order::with('user', 'items.product')->findOrFail($orderId);
        return view('orders_admin_show', compact('order'));
    }

    // Update order status
    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered'
        ]);

        $order = Order::findOrFail($orderId);
        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }
}

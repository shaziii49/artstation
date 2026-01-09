<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_products' => Product::count(),
            'low_stock_products' => Product::where('stock', '<', 10)->count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'shipped_orders' => Order::where('status', 'shipped')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total'),
            'total_customers' => User::where('is_admin', false)->count(),
        ];

        // Get low stock products
        $lowStockProducts = Product::where('stock', '<', 10)->with('category')->get();

        // Get recent orders
        $recentOrders = Order::with('user', 'items')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard_admin', compact('stats', 'lowStockProducts', 'recentOrders'));
    }
}

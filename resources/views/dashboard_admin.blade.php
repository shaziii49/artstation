@extends('layouts.app_admin')

@section('title', 'Admin Dashboard')

@push('styles')
    <style>
        .admin-header { background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .admin-header h1 { color: #333; margin-bottom: 10px; }
        .admin-header p { color: #666; }
        .admin-nav { background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .admin-nav a { display: inline-block; padding: 10px 20px; margin-right: 10px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .admin-nav a:hover { background: #0056b3; }
        .admin-nav a.secondary { background: #6c757d; }
        .admin-nav a.secondary:hover { background: #5a6268; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .no-img-small { width: 50px; height: 50px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #999; font-size: 10px; border-radius: 4px; }
    </style>
@endpush

@section('content')
    <!-- Remove the nav from content since it's in layout, but add custom nav for dashboard -->
    <div style="margin: -30px -30px 30px -30px; padding: 30px; background: white; border-radius: 8px 8px 0 0;">
        <!-- Header -->
        <div class="admin-header" style="margin: 0; box-shadow: none;">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, {{ auth()->user()->name }}! Here's your store overview.</p>
        </div>

        <!-- Quick Navigation -->
        <div class="admin-nav" style="margin: 20px 0 0 0; box-shadow: none;">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}">Manage Categories</a>
            <a href="{{ route('admin.products.index') }}">Manage Products</a>
            <a href="{{ route('admin.orders.index') }}">Manage Orders</a>
            <a href="{{ route('home') }}" class="secondary">View Store</a>
            <a href="{{ route('dashboard') }}" class="secondary">User Dashboard</a>
        </div>
    </div>

    <!-- Main Statistics -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-number">{{ $stats['total_products'] }}</div>
            <div class="stat-label">Total Products</div>
        </div>

        <div class="stat-card success">
            <div class="stat-number">{{ $stats['total_categories'] }}</div>
            <div class="stat-label">Categories</div>
        </div>

        <div class="stat-card warning">
            <div class="stat-number">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Total Orders</div>
        </div>

        <div class="stat-card danger">
            <div class="stat-number">{{ $stats['total_customers'] }}</div>
            <div class="stat-label">Customers</div>
        </div>

        <div class="stat-card info">
            <div class="stat-number">${{ number_format($stats['total_revenue'], 0) }}</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>

    <!-- Order Statistics -->
    <div class="order-stats">
        <div class="order-stat-card pending">
            <h3>{{ $stats['pending_orders'] }}</h3>
            <p>Pending Orders</p>
        </div>

        <div class="order-stat-card processing">
            <h3>{{ $stats['processing_orders'] }}</h3>
            <p>Processing Orders</p>
        </div>

        <div class="order-stat-card shipped">
            <h3>{{ $stats['shipped_orders'] }}</h3>
            <p>Shipped Orders</p>
        </div>

        <div class="order-stat-card delivered">
            <h3>{{ $stats['delivered_orders'] }}</h3>
            <p>Delivered Orders</p>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="section">
        <h2>⚠️ Low Stock Products (Less than 10)</h2>

        @if($lowStockProducts->count() > 0)
            <table>
                <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Stock</th>
                    <th>Price</th>
                </tr>
                </thead>
                <tbody>
                @foreach($lowStockProducts as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
                            @else
                                <div class="no-img-small">No Image</div>
                            @endif
                        </td>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ $product->category->name }}</td>
                        <td class="stock-low">{{ $product->stock }} left</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">✓ All products are well stocked!</div>
        @endif
    </div>

    <!-- Recent Orders -->
    <div class="section">
        <h2>📦 Recent Orders</h2>

        @if($recentOrders->count() > 0)
            <table>
                <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                @foreach($recentOrders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->items->count() }} items</td>
                        <td><strong>${{ number_format($order->total, 2) }}</strong></td>
                        <td>
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="empty">No orders yet</div>
        @endif
    </div>
@endsection

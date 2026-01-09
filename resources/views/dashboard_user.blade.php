@extends('layouts.app_public')

@section('title', 'My Dashboard')

@push('styles')
    <style>
        .header { background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header h1 { color: #333; margin-bottom: 10px; }
        .header p { color: #666; }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <div class="header">
        <h1>Welcome back, {{ auth()->user()->name }}! 👋</h1>
        <p>Here's an overview of your shopping activity</p>
    </div>

    <!-- Quick Navigation -->
    <div class="nav-cards">
        <a href="{{ route('home') }}" class="nav-card">
            <div class="icon">🛍️</div>
            <h3>Browse Products</h3>
            <p>Discover new items</p>
        </a>

        <a href="{{ route('cart.index') }}" class="nav-card">
            <div class="icon">🛒</div>
            <h3>My Cart</h3>
            <p>
                @if(session('cart'))
                    {{ count(session('cart')) }} items
                @else
                    Empty cart
                @endif
            </p>
        </a>

        <a href="{{ route('orders.index') }}" class="nav-card">
            <div class="icon">📦</div>
            <h3>My Orders</h3>
            <p>Track your orders</p>
        </a>

        <a href="{{ route('profile.edit') }}" class="nav-card">
            <div class="icon">⚙️</div>
            <h3>Settings</h3>
            <p>Edit your profile</p>
        </a>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-number">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Total Orders</div>
        </div>

        <div class="stat-card warning">
            <div class="stat-number">{{ $stats['pending_orders'] }}</div>
            <div class="stat-label">Pending Orders</div>
        </div>

        <div class="stat-card info">
            <div class="stat-number">{{ $stats['processing_orders'] }}</div>
            <div class="stat-label">Processing</div>
        </div>

        <div class="stat-card success">
            <div class="stat-number">{{ $stats['delivered_orders'] }}</div>
            <div class="stat-label">Delivered</div>
        </div>

        <div class="stat-card money">
            <div class="stat-number">${{ number_format($stats['total_spent'], 0) }}</div>
            <div class="stat-label">Total Spent</div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="section">
        <h2>📦 Recent Orders</h2>

        @if($recentOrders->count() > 0)
            @foreach($recentOrders as $order)
                <div class="order-card">
                    <!-- Order Header -->
                    <div class="order-header">
                        <div>
                            <div class="order-number">Order #{{ $order->id }}</div>
                            <div class="order-date">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                        <div>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="order-items">
                        @foreach($order->items as $item)
                            <div class="order-item">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="item-img">
                                @else
                                    <div class="no-img" style="width: 60px; height: 60px; font-size: 11px;">No Image</div>
                                @endif

                                <div class="item-details">
                                    <div class="item-name">{{ $item->product->name }}</div>
                                    <div class="item-qty">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</div>
                                </div>

                                <div class="item-price">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Footer -->
                    <div class="order-footer">
                        <div class="order-total">
                            Total: <span>${{ number_format($order->total, 2) }}</span>
                        </div>
                        <a href="{{ route('orders.show', $order->id) }}" class="btn">View Details</a>
                    </div>
                </div>
            @endforeach

            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ route('orders.index') }}" class="btn">View All Orders</a>
            </div>
        @else
            <div class="empty-state">
                <h2>No orders yet</h2>
                <p>Start shopping to see your orders here</p>
                <a href="{{ route('home') }}" class="btn" style="margin-top: 20px;">Browse Products</a>
            </div>
        @endif
    </div>
@endsection

@extends('layouts.app_admin')

@section('title', 'Manage Orders - Admin')

@section('content')
    <h1>Manage Orders</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-number">{{ $orders->count() }}</div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-card warning">
            <div class="stat-number">{{ $orders->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card info">
            <div class="stat-number">{{ $orders->where('status', 'processing')->count() }}</div>
            <div class="stat-label">Processing</div>
        </div>
        <div class="stat-card success">
            <div class="stat-number">${{ number_format($orders->where('status', 'delivered')->sum('total'), 2) }}</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters">
        <form action="{{ route('admin.orders.index') }}" method="GET">
            <div class="filter-group">
                <label>Search Order/Customer</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Order ID or customer name...">
            </div>

            <div class="filter-group">
                <label>Filter by Status</label>
                <select name="status">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                </select>
            </div>

            <div class="filter-group">
                <label>&nbsp;</label>
                <button type="submit">Apply Filters</button>
            </div>

            @if(request('search') || request('status'))
                <div class="filter-group">
                    <label>&nbsp;</label>
                    <a href="{{ route('admin.orders.index') }}" class="clear-btn">Clear</a>
                </div>
            @endif
        </form>
    </div>

    <!-- Orders Table -->
    @if($orders->count() > 0)
        <table>
            <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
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
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn">View Details</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">
            <h2>No orders found</h2>
            <p>Orders will appear here once customers place them</p>
        </div>
    @endif
@endsection

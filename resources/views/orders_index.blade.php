@extends('layouts.app_public')

@section('title', 'My Orders')

@section('content')
    <h1>My Orders</h1>

    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="order-card">
                <!-- Order Header -->
                <div class="order-header">
                    <div>
                        <div class="order-number">Order #{{ $order->id }}</div>
                        <div class="order-date">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</div>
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
                                <div class="item-qty">Quantity: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</div>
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
    @else
        <div class="empty-state">
            <h2>No Orders Yet</h2>
            <p>You haven't placed any orders yet</p>
            <a href="{{ route('home') }}" class="btn" style="margin-top: 20px;">Start Shopping</a>
        </div>
    @endif
@endsection

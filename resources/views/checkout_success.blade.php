@extends('layouts.app_public')

@section('title', 'Order Placed Successfully')

@section('content')
    <!-- Success Message -->
    <div style="background: white; padding: 40px; border-radius: 8px; text-align: center; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div style="font-size: 80px; color: #28a745; margin-bottom: 20px;">✓</div>
        <h1 style="color: #28a745; margin-bottom: 10px;">Order Placed Successfully!</h1>
        <p style="color: #666; font-size: 16px;">Thank you for your order. Your order number is <strong>#{{ $order->id }}</strong></p>
    </div>

    <!-- Order Details -->
    <div class="order-box">
        <h2>Order Details</h2>

        <div class="info-row">
            <span class="info-label">Order Number:</span>
            <span class="info-value">#{{ $order->id }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Order Date:</span>
            <span class="info-value">{{ $order->created_at->format('d M Y, h:i A') }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Status:</span>
            <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Payment Method:</span>
            <span class="info-value">💵 Cash on Delivery</span>
        </div>

        <div class="info-row">
            <span class="info-label">Phone:</span>
            <span class="info-value">{{ $order->phone }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Delivery Address:</span>
            <span class="info-value">{{ $order->address }}</span>
        </div>

        <!-- Order Items -->
        <div style="margin-top: 30px;">
            <h3 style="color: #333; margin-bottom: 15px;">Order Items</h3>
            @foreach($order->items as $item)
                <div class="order-item">
                    <div class="item-details">
                        <div class="item-name">{{ $item->product->name }}</div>
                        <div class="item-qty">Quantity: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</div>
                    </div>
                    <div class="item-price">${{ number_format($item->price * $item->quantity, 2) }}</div>
                </div>
            @endforeach

            <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #dee2e6; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 16px; color: #666;">Total Amount:</span>
                <strong style="font-size: 28px; color: #28a745;">${{ number_format($order->total, 2) }}</strong>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ route('home') }}" class="btn">Continue Shopping</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">View Dashboard</a>
    </div>
@endsection

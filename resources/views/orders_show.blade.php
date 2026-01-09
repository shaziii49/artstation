@extends('layouts.app_public')

@section('title', 'Order #' . $order->id . ' Details')

@section('content')
    <a href="{{ route('orders.index') }}" class="breadcrumb" style="display: inline-block; margin-bottom: 20px;">← Back to My Orders</a>

    <h1>Order #{{ $order->id }} Details</h1>

    <!-- Order Information -->
    <div class="order-box">
        <h2>Order Information</h2>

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
    </div>

    <!-- Order Items -->
    <div class="order-box" style="margin-top: 20px;">
        <h2>Order Items</h2>

        @foreach($order->items as $item)
            <div class="order-item">
                @if($item->product->image)
                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="item-img">
                @else
                    <div class="no-img" style="width: 80px; height: 80px; font-size: 11px;">No Image</div>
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

        <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #dee2e6; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 16px; color: #666;">Total Amount:</span>
            <strong style="font-size: 28px; color: #28a745;">${{ number_format($order->total, 2) }}</strong>
        </div>
    </div>

    <div style="margin-top: 30px; text-align: center;">
        <a href="{{ route('orders.index') }}" class="btn">Back to My Orders</a>
    </div>
@endsection

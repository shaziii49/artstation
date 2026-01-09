@extends('layouts.app_admin')

@section('title', 'Order #' . $order->id . ' - Admin')

@section('content')
    <h1>Order #{{ $order->id }} Details</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="layout">
        <!-- Left: Order Info -->
        <div>
            <!-- Order Information -->
            <div class="box">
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
                    <span class="info-label">Customer Name:</span>
                    <span class="info-value">{{ $order->user->name }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Customer Email:</span>
                    <span class="info-value">{{ $order->user->email }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $order->phone }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Delivery Address:</span>
                    <span class="info-value">{{ $order->address }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value">💵 Cash on Delivery</span>
                </div>
            </div>

            <!-- Order Items -->
            <div class="box" style="margin-top: 20px;">
                <h2>Order Items</h2>

                @foreach($order->items as $item)
                    <div class="item-row">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="item-img">
                        @else
                            <div class="no-image">No Image</div>
                        @endif

                        <div class="item-info">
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
        </div>

        <!-- Right: Status Update -->
        <div>
            <div class="box">
                <h2>Update Status</h2>

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="status-form">
                    @csrf

                    <label style="display: block; margin-bottom: 10px; font-weight: bold; color: #333;">Change Order Status</label>
                    <select name="status" required>
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>

                    <button type="submit">Update Status</button>
                </form>
            </div>
        </div>
    </div>
@endsection

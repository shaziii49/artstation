@extends('layouts.app_public')

@section('title', 'Checkout')

@section('content')
    <h1>Checkout</h1>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="checkout-layout">
        <!-- Left: Order Summary -->
        <div class="order-box">
            <h2>Order Summary</h2>

            @foreach($cart as $id => $item)
                <div style="display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #f0f0f0;">
                    <div style="flex: 1;">
                        <div class="item-name">{{ $item['name'] }}</div>
                        <div class="item-qty">Quantity: {{ $item['quantity'] }} × ${{ number_format($item['price'], 2) }}</div>
                    </div>
                    <div class="item-price">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                </div>
            @endforeach

            <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #dee2e6; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 16px; color: #666;">Total Amount:</span>
                <strong style="font-size: 28px; color: #28a745;">${{ number_format($total, 2) }}</strong>
            </div>
        </div>

        <!-- Right: Delivery Info Form -->
        <div class="delivery-box">
            <h2>Delivery Information</h2>

            <div class="payment-info">
                <strong>💵 Payment Method: Cash on Delivery</strong>
                <p style="margin-top: 5px; font-size: 14px;">Pay when you receive your order</p>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number (10-15 digits)" pattern="[0-9]{10,15}" title="Please enter 10-15 digits only" required>
                    @error('phone')
                    <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <textarea id="address" name="address" placeholder="Enter your complete delivery address" required>{{ old('address') }}</textarea>
                    @error('address')
                    <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn" style="width: 100%; background: #28a745;">Place Order (Cash on Delivery)</button>
                <a href="{{ route('cart.index') }}" class="btn btn-secondary" style="width: 100%; text-align: center; margin-top: 10px; display: block;">Back to Cart</a>
            </form>
        </div>
    </div>
@endsection

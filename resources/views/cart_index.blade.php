@extends('layouts.app_public')

@section('title', 'Shopping Cart')

@section('content')
    <h1>Shopping Cart</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if(count($cart) > 0)
        <div class="cart-box">
            <table class="cart-table">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td>
                            @if($item['image'])
                                <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="item-img">
                            @else
                                <div class="no-img" style="width: 80px; height: 80px; font-size: 11px;">No Image</div>
                            @endif
                        </td>
                        <td class="item-name">{{ $item['name'] }}</td>
                        <td class="item-price">${{ number_format($item['price'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $id) }}" method="POST" style="display: flex; gap: 5px; align-items: center;">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" style="width: 60px; padding: 5px; text-align: center; border: 1px solid #ddd; border-radius: 4px;">
                                <button type="submit" style="padding: 5px 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">Update</button>
                            </form>
                            <small style="color: #666; display: block; margin-top: 5px;">Max: {{ $item['stock'] }}</small>
                        </td>
                        <td class="item-price">${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button type="submit" style="padding: 5px 10px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;" onclick="return confirm('Remove this item?')">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 4px; text-align: right;">
                <h3 style="font-size: 24px; color: #333; margin-bottom: 20px;">Cart Total</h3>
                <div style="font-size: 32px; font-weight: bold; color: #28a745; margin-bottom: 20px;">${{ number_format($total, 2) }}</div>
                <a href="{{ route('home') }}" class="btn btn-secondary">Continue Shopping</a>

                @auth
                    <a href="{{ route('checkout.index') }}" class="btn">Proceed to Checkout</a>
                @else
                    <a href="{{ route('login') }}" class="btn">Login to Checkout</a>
                @endauth
            </div>
        </div>
    @else
        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Add some products to your cart to continue shopping</p>
            <a href="{{ route('home') }}" class="btn" style="margin-top: 20px;">Browse Products</a>
        </div>
    @endif
@endsection

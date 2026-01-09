@extends('layouts.app_public')

@section('title', $product->name)

@section('content')
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('home', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a> /
        {{ $product->name }}
    </div>

    <!-- Product Details -->
    <div class="product-section">
        <div class="product-layout">
            <!-- Left: Image -->
            <div>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                @else
                    <div class="no-img" style="height: 400px; font-size: 18px;">No Image Available</div>
                @endif
            </div>

            <!-- Right: Info -->
            <div>
                <span class="category-badge">{{ $product->category->name }}</span>
                <h1>{{ $product->name }}</h1>
                <div class="price">${{ number_format($product->price, 2) }}</div>

                <div class="stock-info">
                    @if($product->stock > 10)
                        <span class="stock-ok">✓ In Stock ({{ $product->stock }} available)</span>
                    @elseif($product->stock > 0)
                        <span class="low-stock">⚠ Only {{ $product->stock }} left!</span>
                    @else
                        <span class="low-stock">✗ Out of Stock</span>
                    @endif
                </div>

                @if($product->description)
                    <div class="description">
                        <h3 style="margin-bottom: 10px; color: #333;">Description</h3>
                        <p>{{ $product->description }}</p>
                    </div>
                @endif

                <div>
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn">Add to Cart</button>
                        </form>
                    @else
                        <button class="btn" disabled style="background: #ccc; cursor: not-allowed;">Out of Stock</button>
                    @endif
                    <a href="{{ route('home') }}" class="btn btn-secondary" style="margin-left: 10px;">Back to Shop</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="section">
            <h2>You May Also Like</h2>
            <div class="products-grid">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('products.show', $related) }}" class="product-box">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="product-img">
                        @else
                            <div class="no-img">No Image</div>
                        @endif

                        <div class="product-details">
                            <div class="product-name">{{ $related->name }}</div>
                            <div class="product-price">${{ number_format($related->price, 2) }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
@endsection

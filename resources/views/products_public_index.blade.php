@extends('layouts.app_public')

@section('title', 'Shop Products')

@section('content')
    <h1>Browse Products</h1>

    <!-- Search & Filter -->
    <!-- Search & Filter -->
    <div class="filters">
        <form action="{{ route('home') }}" method="GET">
            <!-- Hidden field to stay on browse page -->
            <input type="hidden" name="browse" value="true">

            <div class="filter-group">
                <label>Search Products</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name...">
            </div>

            <div class="filter-group">
                <label>Filter by Category</label>
                <select name="category">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group" style="flex: 0 0 auto; min-width: auto;">
                <label>&nbsp;</label>
                <!-- THIS IS WHERE: Flex container with 8px gap between buttons -->
                <div style="display: flex; gap: 8px;">
                    <button type="submit">Search</button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('home') }}?browse=true" class="clear-btn">Clear</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Products -->
    @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product) }}" class="product-box">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img">
                    @else
                        <div class="no-img">No Image</div>
                    @endif

                    <div class="product-details">
                        <div class="category-tag">{{ $product->category->name }}</div>
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-price">${{ number_format($product->price, 2) }}</div>
                        <div class="product-stock {{ $product->stock < 10 ? 'low-stock' : '' }}">
                            {{ $product->stock }} in stock
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <h2>No products found</h2>
            <p>Try different search terms or clear filters</p>
        </div>
    @endif
@endsection

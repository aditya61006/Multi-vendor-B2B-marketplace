@extends('layouts.app')

@section('title', 'Explore Products')

@section('content')

    <section class="listing-hero">
        <div class="container">
            <h1>Explore Products</h1>
            <p>Find quality products from trusted suppliers.</p>

            <form method="GET" action="{{ route('buyer.products.index') }}" class="search-box">

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search products or suppliers...">

                <button type="submit">Search</button>
            </form>
        </div>
    </section>

    <section class="section container">

        <h2 class="section-title">Available Products</h2>

        <div class="filter-section">
            <form method="GET" action="{{ route('buyer.products.index') }}">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products">

                <select name="category">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="primary-btn">Apply Filter</button>
            </form>
        </div>

        <div class="product-grid">

            @forelse($products as $product)

                <div class="product-card">

                    @if($product->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <div class="product-placeholder">
                            No Image Available
                        </div>
                    @endif

                    <h3>{{ $product->name }}</h3>

                    <p>{{ $product->category->name ?? 'General' }}</p>

                    <p class="product-price">
                        {{ $product->price ? '₹' . number_format($product->price, 2) : 'Price on Request' }}
                    </p>

                    <p>Supplier: {{ $product->company->company_name }}</p>

                    <a href="{{ route('buyer.products.show', $product->id) }}" class="primary-btn">
                        View Details
                    </a>

                </div>

            @empty

                <p>No products found. Try another search.</p>

            @endforelse

        </div>

        <div class="pagination-wrapper">
            {{ $products->withQueryString()->links() }}
        </div>

    </section>

@endsection
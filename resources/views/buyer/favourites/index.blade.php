@extends('layouts.app')

@section('title', 'My Favourites')

@section('content')


    <div class="container favourites-page">

        <div class="favourites-heading">
            <h1>My Favourite Products</h1>
            <p>Your saved products, all in one place.</p>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="favourites-grid">

            @forelse($favourites as $favourite)

                <div class="product-card">

                    @if($favourite->product->images->first())
                        <img src="{{ asset('storage/' . $favourite->product->images->first()->image_path) }}"
                            alt="{{ $favourite->product->name }}">
                    @else
                        <div class="product-placeholder">
                            No Image Available
                        </div>
                    @endif

                    <div class="product-card-content">

                        <h3>{{ $favourite->product->name }}</h3>

                        <p>
                            Category:
                            {{ $favourite->product->category->name }}
                        </p>

                        <p>
                            Supplier:
                            {{ $favourite->product->company->company_name }}
                        </p>

                        <h3 class="product-price">
                            {{ $favourite->product->price
                ? '₹' . $favourite->product->price
                : 'Negotiable' }}
                        </h3>

                        <a href="{{ route('buyer.products.show', $favourite->product->id) }}" class="primary-btn">
                            View Product
                        </a>

                        <form method="POST" action="{{ route('buyer.favourites.destroy', $favourite->id) }}"
                            onsubmit="return confirm('Remove this product from favourites?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="remove-favourite-btn">
                                ♥ Remove Favourite
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="empty-favourites">
                    <h3>No Favourite Products Yet</h3>
                    <p>You haven't saved any products.</p>

                    <a href="{{ route('buyer.products.index') }}" class="primary-btn">
                        Explore Products
                    </a>
                </div>

            @endforelse

        </div>

        <div class="pagination-wrapper">
            {{ $favourites->links() }}
        </div>

    </div>

@endsection
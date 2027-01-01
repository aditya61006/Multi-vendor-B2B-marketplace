@extends('layouts.app')

@section('title', 'B2B Marketplace - Find Suppliers')

@section('content')

                      
                        <section class="hero">
                            <div class="container">
                                <h1>Find the Right Products & Suppliers</h1>
                                <p>Connect with trusted businesses and grow your business.</p>

                                <form class="search-box" action="{{ url('/') }}" method="GET">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products...">
                                    <button type="submit">Search</button>
                                </form>
                            </div>
                        </section>

                        <section class="section container" id="categories">
                            <h2 class="section-title">Popular Categories</h2>

                            <div class="category-grid">
                                @forelse($categories as $category)
                                    <div class="category-card">
                                        <h3>{{ $category->name }}</h3>
                                    </div>
                                @empty
                                    <p>No categories available.</p>
                                @endforelse
                            </div>
                        </section>

                            @if(request('search'))
                            <h2 class="section-title container">
                                Search Results for "{{ request('search') }}"
                            </h2>
                        @endif

                <section class="section container" id="products">
                            <h2 class="section-title">Featured Products</h2>


                            <div class="product-grid">
                                @forelse($products as $product)
                                    <div class="product-card">

                                        @if($product->images->isNotEmpty())
                                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}"
                                                width="100%" height="160" style="object-fit: contain;">
                                        @else
                                            <div style="height: 160px; display:flex; align-items:center; justify-content:center; background:#f5f7fa;">
                                                No Image
                                            </div>
                                        @endif

                                        <h3>{{ $product->name }}</h3>

                                        <p>{{ $product->category->name ?? 'General' }}</p>

                                        <p>
                                            {{ $product->price ? '₹' . number_format($product->price, 2) : 'Price on request' }}
                                        </p>

                                        <p>
                                            Supplier: {{ $product->company->company_name }}
                                        </p>

                                        <a href="{{ route('buyer.products.show', $product->id) }}" class="primary-btn">
                                            View Details
                                        </a>

                                    </div>
                                @empty
                                    <p>No products available currently.</p>
                                @endforelse
                            </div>
                        </section>

            <footer class="main-footer">
                <div class="container footer-grid">

                    <div>
                        <h2>B2B MARKET</h2>
                        <p>
                            Connecting buyers and suppliers to make
                            business easier and faster.
                        </p>
                    </div>

                    <div>
                        <h3>Quick Links</h3>
                        <a href="/">Home</a>
                        <a href="#categories">Categories</a>
                        <a href="#products">Products</a>
                    </div>

                    <div>
                        <h3>For Business</h3>
                        <a href="{{ route('register.seller') }}">Become a Seller</a>
                        <a href="{{ route('register.buyer') }}">Join as Buyer</a>
                        <a href="{{ route('login') }}">Login</a>
                    </div>

                    <div>
                        <h3>Contact</h3>
                        <p>Email: support@b2bmarket.com</p>
                        <p>India</p>
                    </div>

                </div>

                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} B2B Market. All rights reserved.</p>
                </div>
            </footer>

    <script>
        function toggleMenu() {
            document.querySelector('.nav-links').classList.toggle('active');
        }
    </script>
@endsection
@extends('layouts.app')

@section('title', $product->name)

@section('content')

    <div class="container product-detail-page">

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="product-detail-grid">

            <div class="product-detail-card">

                <h1>{{ $product->name }}</h1>

                <p class="product-category">
                    Category: {{ $product->category->name }}
                </p>

                <div class="product-gallery">
                    @forelse($product->images as $image)
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}">
                    @empty
                        <p>No product images available.</p>
                    @endforelse
                </div>

                <div class="product-information">
                    <h2>Product Information</h2>

                    <p>
                        {{ $product->description ?? 'No description available.' }}
                    </p>

                    <div class="product-detail-info">
                        <div>
                            <span>Price</span>
                            <strong>
                                {{ $product->price ? '₹' . $product->price : 'Negotiable' }}
                            </strong>
                        </div>

                        <div>
                            <span>Minimum Order Quantity</span>
                            <strong>{{ $product->moq }} {{ $product->unit }}</strong>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('buyer.favourites.store', $product->id) }}">
                    @csrf
                    <button type="submit" class="secondary-btn">
                        ♥ Add to Favourites
                    </button>
                </form>

            </div>

            <div class="supplier-card">

                <h2>Supplier Information</h2>

                <div class="supplier-details">
                    <p>
                        <strong>Company</strong>
                        {{ $product->company->company_name }}
                    </p>

                    <p>
                        <strong>Supplier Name</strong>
                        {{ $product->company->user->name }}
                    </p>

                    <p>
                        <strong>Email</strong>
                        {{ $product->company->email }}
                    </p>

                    <p>
                        <strong>Phone</strong>
                        {{ $product->company->phone ?? 'Not provided' }}
                    </p>

                    <p>
                        <strong>Address</strong>
                        {{ $product->company->address ?? 'Not provided' }}
                    </p>
                </div>

                <hr>

                <h2>Send Product Enquiry</h2>

                @if($errors->any())
                    <div class="error-message">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('buyer.products.enquiry', $product->id) }}">

                    @csrf

                    <label>Quantity</label>
                    <input type="number" name="quantity" step="0.01" min="0.01" value="{{ old('quantity') }}" required>

                    <label>Unit</label>
                    <input type="text" name="unit" placeholder="Pieces, Kg, Tons" value="{{ old('unit') }}" required>

                    <label>Message</label>
                    <textarea name="message" rows="4" placeholder="Describe your requirements..."
                        required>{{ old('message') }}</textarea>

                    <label>Your Name</label>
                    <input type="text" name="contact_name" value="{{ old('contact_name', auth()->user()->name) }}" required>

                    <label>Email</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', auth()->user()->email) }}"
                        required>

                    <label>Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone') }}" required>

                    <button type="submit" class="primary-btn enquiry-btn">
                        Send Enquiry
                    </button>

                </form>

            </div>

        </div>

        <a href="{{ route('buyer.products.index') }}" class="back-link">
            ← Back to Products
        </a>

    </div>

@endsection
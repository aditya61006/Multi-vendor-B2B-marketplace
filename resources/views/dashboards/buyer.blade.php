@extends('layouts.app')

@section('title', 'Buyer Dashboard')

@section('content')

    <section class="dashboard-hero">
        <div class="container">
            <h1>Welcome to Your Buyer Dashboard</h1>
            <p>Discover products, connect with suppliers and grow your business.</p>
            <a href="{{ route('buyer.products.index') }}" class="primary-btn">
                Explore Products
            </a>
        </div>
    </section>

    <section class="section container">
        <h2 class="section-title">Your Marketplace</h2>

        <div class="dashboard-grid">
            <a href="{{ route('buyer.products.index') }}" class="dashboard-card">
                <h3>Browse Products</h3>
                <p>Explore products from approved suppliers.</p>
            </a>

            <a href="{{ route('buyer.enquiries.index') }}" class="dashboard-card">
                <h3>My Enquiries</h3>
                <p>Track your enquiries and seller responses.</p>
            </a>

            <a href="{{ route('buyer.favourites.index') }}" class="dashboard-card">
                <h3>My Favourites</h3>
                <p>Find your saved products.</p>
            </a>

            <a href="{{ route('buyer.profile.edit') }}" class="dashboard-card">
                <h3>My Profile</h3>
                <p>Manage your personal information.</p>
            </a>
        </div>
    </section>

@endsection
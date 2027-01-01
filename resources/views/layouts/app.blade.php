<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'B2B Marketplace')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="site-header">
        <div class="container header-content">

            @auth
                @if(auth()->user()->role === 'buyer')
                    <a href="/buyer/dashboard" class="logo">B2B MARKET</a>
                @elseif(auth()->user()->role === 'seller')
                    <a href="/seller/dashboard" class="logo">B2B MARKET</a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="/admin/dashboard" class="logo">B2B MARKET</a>
                @endif
            @else
                <a href="/" class="logo">B2B MARKET</a>
            @endauth

            <button class="menu-toggle" onclick="toggleMenu()">☰</button>

            <nav class="nav-links">

                @guest

                    <a href="/">Home</a>
                    <a href="/#categories">Categories</a>
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register.buyer') }}">Join as Buyer</a>
                    <a href="{{ route('register.seller') }}">Become a Seller</a>
 
                @else

                    @if(auth()->user()->role === 'buyer')

                        <a href="/buyer/dashboard">Home</a>
                        <a href="{{ route('buyer.products.index') }}">Products</a>
                        <a href="/buyer/enquiries">My Enquiries</a>
                        <a href="/buyer/favourites">Favourites</a>
                        <a href="/buyer/profile">Profile</a>

                    @elseif(auth()->user()->role === 'seller')

                        <a href="/seller/dashboard">Home</a>
                        <a href="/seller/products">My Products</a>
                        <a href="/seller/enquiries">Enquiries</a>
                        <a href="/seller/company/profile">Company Profile</a>

                    @elseif(auth()->user()->role === 'admin')

                        <a href="/admin/dashboard">Home</a>
                        <a href="/admin/categories">Categories</a>

                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>

                @endguest

            </nav>

        </div>
    </header>

    @yield('content')

    <script>
        function toggleMenu() {
            document.querySelector('.nav-links').classList.toggle('active');
        }
    </script>

</body>

</html>
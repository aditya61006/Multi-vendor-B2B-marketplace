<h1>Buyer Dashboard</h1>
<p>Welcome, Buyer!</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
    <a href="{{ route('buyer.products.index') }}">
        Browse Products
    </a>
    <p>
        <a href="{{ route('buyer.enquiries.index') }}">
            My Enquiry History
        </a>
    </p>
    <p>
        <a href="{{ route('buyer.favourites.index') }}">
            My Favourite Products
        </a>
    </p>
</form>
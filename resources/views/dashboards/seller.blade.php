<h1>Seller Dashboard</h1>
<p>Welcome, Seller!</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <p>
        <a href="{{ route('seller.enquiries.index') }}">
            View Incoming Enquiries
        </a>
        <a href="{{ route('seller.company.edit') }}">
            Manage Company Profile
        </a>
    </p>
    <button type="submit">Logout</button>
</form>
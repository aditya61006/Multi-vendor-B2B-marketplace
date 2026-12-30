<h1>Admin Dashboard</h1>
<p>Welcome, Admin!</p>
<h2>Marketplace Statistics</h2>

<div>
    <h3>Total Users: {{ $stats['total_users'] }}</h3>
    <h3>Total Buyers: {{ $stats['total_buyers'] }}</h3>
    <h3>Total Sellers: {{ $stats['total_sellers'] }}</h3>
    <h3>Total Companies: {{ $stats['total_companies'] }}</h3>
    <h3>Total Products: {{ $stats['total_products'] }}</h3>
    <h3>Active Products: {{ $stats['active_products'] }}</h3>
    <h3>Total Enquiries: {{ $stats['total_enquiries'] }}</h3>
</div>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
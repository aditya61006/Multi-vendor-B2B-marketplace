<h1>Seller Dashboard</h1>
<p>Welcome, Seller!</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
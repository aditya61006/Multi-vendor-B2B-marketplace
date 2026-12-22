<h1>Buyer Dashboard</h1>
<p>Welcome, Buyer!</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
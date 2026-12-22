<!DOCTYPE html>
<html>

<head>
    <title>Buyer Registration</title>
</head>

<body>

    <h2>Buyer Registration</h2>

    @if ($errors->any())
    @foreach ($errors->all() as $error)
    <p style="color:red;">{{ $error }}</p>
    @endforeach
    @endif

    <form method="POST" action="{{ url('/register/buyer') }}">
        @csrf

        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required>
        <br><br>

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <br><br>

        <input type="password" name="password" placeholder="Password" required>
        <br><br>

        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <br><br>

        <button type="submit">Register as Buyer</button>
    </form>

</body>

</html>

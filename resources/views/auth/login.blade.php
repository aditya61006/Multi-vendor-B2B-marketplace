<!DOCTYPE html>
<html>

<head>
    <title>Login - B2B Marketplace</title>
</head>

<body>

    <h2>Login</h2>

    @if ($errors->any())
        <div style="color:red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <br>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <br>

        <div>
            <label>
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>
        </div>

        <br>

        <button type="submit">Login</button>
        <a href="{{ route('password.request') }}">
            Forgot Password?
        </a>
    </form>

</body>

</html>
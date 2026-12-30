<h2>Forgot Password</h2>

@if (session('status'))
    <p>{{ session('status') }}</p>
@endif

@if ($errors->any())
    <p>{{ $errors->first() }}</p>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <label>Email Address</label>
    <input type="email" name="email" required>

    <button type="submit">Send Password Reset Link</button>
</form>
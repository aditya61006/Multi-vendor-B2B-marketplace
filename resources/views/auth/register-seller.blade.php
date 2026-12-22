<!DOCTYPE html>
<html>

<head>
    <title>Seller Registration</title>
</head>

<body>

    <h2>Seller Registration</h2>

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color:red;">{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ url('/register/seller') }}">
        @csrf

        <h3>Personal Information</h3>

        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required>
        <br><br>

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <br><br>

        <input type="password" name="password" placeholder="Password" required>
        <br><br>

        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <br><br>

        <h3>Company Information</h3>

        <input type="text" name="company_name" placeholder="Company Name" value="{{ old('company_name') }}" required>
        <br><br>

        <textarea name="description" placeholder="Company Description">{{ old('description') }}</textarea>
        <br><br>

        <input type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}">
        <br><br>

        <textarea name="address" placeholder="Company Address">{{ old('address') }}</textarea>
        <br><br>

        <button type="submit">Register as Seller</button>

    </form>

</body>

</html>
<h2>My Buyer Profile</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if($errors->any())
    @foreach($errors->all() as $error)
        <p style="color: red;">{{ $error }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('buyer.profile.update') }}">
    @csrf
    @method('PUT')

    <label>Full Name</label>
    <input type="text" name="name"
           value="{{ old('name', $user->name) }}" required>

    <br><br>

    <label>Email Address</label>
    <input type="email" name="email"
           value="{{ old('email', $user->email) }}" required>

    <br><br>

    <button type="submit">Update Profile</button>
</form>

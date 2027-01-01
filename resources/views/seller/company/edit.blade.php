<h2>Company Profile</h2>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p style="color: red;">{{ $error }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('seller.company.update') }}" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <label>Company Name</label>
    <input type="text" name="company_name" value="{{ old('company_name', $company->company_name) }}" required>

    <br><br>

    <label>Description</label>
    <textarea name="description">{{ old('description', $company->description) }}</textarea>

    <br><br>

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email', $company->email) }}">

    <br><br>

    <label>Phone</label>
    <input type="text" name="phone" value="{{ old('phone', $company->phone) }}">

    <br><br>

    <label>Address</label>
    <textarea name="address">{{ old('address', $company->address) }}</textarea>

    <br><br>

    <label>Company Logo</label>
    <input type="file" name="logo" accept="image/*">

    @if ($company->logo)
        <p>Current Logo:</p>
        <img src="{{ asset('storage/' . $company->logo) }}" width="120" alt="Company Logo">
    @endif

    <br><br>

    <button type="submit">Update Company Profile</button>
</form>
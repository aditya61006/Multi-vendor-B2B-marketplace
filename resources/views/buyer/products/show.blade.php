<!DOCTYPE html>
<html>

<head>
    <title>{{ $product->name }}</title>
</head>

<body>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif  

    <h1>{{ $product->name }}</h1>

    <h3>Product Information</h3>

    <p><strong>Category:</strong> {{ $product->category->name }}</p>

    <p><strong>Description:</strong>
        {{ $product->description ?? 'No description available.' }}
    </p>
    <h3>Product Images</h3>
    
    @forelse($product->images as $image)
<img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" width="200" style="margin: 10px;">
    @empty
    <p>No product images available.</p>
@endforelse
    
    <p><strong>Price:</strong>
        {{ $product->price ? '₹' . $product->price : 'Negotiable' }}
    </p>

    <p><strong>Minimum Order Quantity:</strong>
        {{ $product->moq }} {{ $product->unit }}
    </p>

    <form method="POST" action="{{ route('buyer.favourites.store', $product->id) }}">
        @csrf
        <button type="submit">Add to Favourites</button>
    </form>

    <hr>

    <h3>Supplier Information</h3>

    <p><strong>Company:</strong>
        {{ $product->company->company_name }}
    </p>

    <p><strong>Supplier Name:</strong>
        {{ $product->company->user->name }}
    </p>

    <p><strong>Email:</strong>
        {{ $product->company->email }}
    </p>

    <p><strong>Phone:</strong>
        {{ $product->company->phone ?? 'Not provided' }}
    </p>

    <p><strong>Address:</strong>
        {{ $product->company->address ?? 'Not provided' }}
    </p>

    <hr>
    
    <h2>Send Product Enquiry</h2>
    
    
    
    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    
    <form method="POST" action="{{ route('buyer.products.enquiry', $product->id) }}">
        @csrf
    
        <p>
            <label>Quantity</label><br>
            <input type="number" name="quantity" step="0.01" min="0.01" required>
        </p>
    
        <p>
            <label>Unit</label><br>
            <input type="text" name="unit" placeholder="Pieces, Kg, Tons" required>
        </p>
    
        <p>
            <label>Message</label><br>
            <textarea name="message" required></textarea>
        </p>
    
        <p>
            <label>Your Name</label><br>
            <input type="text" name="contact_name" value="{{ auth()->user()->name }}" required>
        </p>
    
        <p>
            <label>Email</label><br>
            <input type="email" name="contact_email" value="{{ auth()->user()->email }}" required>
        </p>
    
        <p>
            <label>Phone</label><br>
            <input type="text" name="contact_phone" required>
        </p>
    
        <button type="submit">Send Enquiry</button>
    </form>
    
    <hr>
    
    <a href="{{ route('buyer.products.index') }}">
        Back to Products
    </a>



</body>

</html>
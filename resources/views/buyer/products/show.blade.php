<!DOCTYPE html>
<html>

<head>
    <title>{{ $product->name }}</title>
</head>

<body>

    <h1>{{ $product->name }}</h1>

    <h3>Product Information</h3>

    <p><strong>Category:</strong> {{ $product->category->name }}</p>

    <p><strong>Description:</strong>
        {{ $product->description ?? 'No description available.' }}
    </p>
    <h3>Product Images</h3>
    
    @forelse($product->images as $image)
        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" width="200">
    @empty
        <p>No product images available.</p>
    @endforelse
    
    <p><strong>Price:</strong>
        {{ $product->price ? '₹' . $product->price : 'Negotiable' }}
    </p>

    <p><strong>Minimum Order Quantity:</strong>
        {{ $product->moq }} {{ $product->unit }}
    </p>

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

    <a href="{{ route('buyer.products.index') }}">
        Back to Products
    </a>

</body>

</html>
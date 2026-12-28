<!DOCTYPE html>
<html>

<head>
    <title>My Products</title>
</head>

<body>

    <h1>My Products</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('seller.products.create') }}">
        Add New Product
    </a>

    <hr>

    @forelse($products as $product)


        <div style="border: 1px solid #ccc; padding: 15px; margin: 10px;">
                <div>

                    @foreach($product->images as $image)
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" width="100" style="margin: 5px;">
                    @endforeach
                </div>
            <h3>{{ $product->name }}</h3>

            <p>Price: {{ $product->price ?? 'Negotiable' }}</p>
            <p>MOQ: {{ $product->moq }} {{ $product->unit }}</p>
            <p>Status: {{ ucfirst($product->status) }}</p>
            <a href="{{ route('seller.products.edit', $product->id) }}">
                Edit
            </a>

            <form method="POST" action="{{ route('seller.products.destroy', $product->id) }}" style="display:inline;">

                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')">
                    Delete
                </button>

            </form>
        </div>

    @empty
        <p>You have not added any products yet.</p>
    @endforelse

</body>

</html>
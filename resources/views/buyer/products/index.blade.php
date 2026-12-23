<!DOCTYPE html>
<html>

<head>
    <title>Browse Products</title>
</head>

<body>

    <h1>Browse Products</h1>

    @forelse($products as $product)

        <div style="border:1px solid #ccc; padding:15px; margin:10px;">

            <h3>{{ $product->name }}</h3>

            <p>Category: {{ $product->category->name }}</p>

            <p>Seller: {{ $product->company->company_name }}</p>

            <p>Price: {{ $product->price ?? 'Negotiable' }}</p>

            <p>MOQ: {{ $product->moq }} {{ $product->unit }}</p>

            <a href="{{ route('buyer.products.show', $product->id) }}">
                View Details
            </a>

        </div>

    @empty
        <p>No products available currently.</p>
    @endforelse

    {{ $products->links() }}

</body>

</html>



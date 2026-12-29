<!DOCTYPE html>
<html>

<head>
    <title>Browse Products</title>
</head>

<body>

    <h1>Browse Products</h1>
<form method="GET" action="{{ route('buyer.products.index') }}">

    <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}">

    <select name="category">
        <option value="">All Categories</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Search</button>

    <a href="{{ route('buyer.products.index') }}">Clear</a>

</form>
<p>
    Showing {{ $products->count() }} products
    out of {{ $products->total() }} results.
</p>
<hr>
    @forelse($products as $product)

                <div style="border:1px solid #ccc; padding:15px; margin:10px;">
        @foreach($product->images as $image)
            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" width="100" style="margin: 5px;">
        @endforeach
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



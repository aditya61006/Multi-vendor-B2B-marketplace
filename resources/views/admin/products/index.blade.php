<!DOCTYPE html>
<html>

<head>
    <title>Manage Products</title>
</head>

<body>

    <h1>Manage Products</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif
        
    @forelse($products as $product)

        <div style="border:1px solid #ccc; padding:15px; margin:10px;">

            <h3>{{ $product->name }}</h3>

            <p>Seller: {{ $product->company->company_name }}</p>
            <p>Category: {{ $product->category->name }}</p>
            <p>Price: {{ $product->price ?? 'Negotiable' }}</p>
            <p>MOQ: {{ $product->moq }} {{ $product->unit }}</p>
            <p>Status: {{ ucfirst($product->status) }}</p>

            <form method="POST" action="{{ route('admin.products.updateStatus', $product->id) }}">

                @csrf
                @method('PATCH')

                <select name="status">
                    <option value="active">Approve</option>
                    <option value="inactive">Deactivate / Reject</option>
                </select>

                <button type="submit">Update Status</button>

            </form>

        </div>

    @empty
        <p>No products found.</p>
    @endforelse

</body>

</html>

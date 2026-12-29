<!DOCTYPE html>
<html>

<head>
    <title>My Favourites</title>
</head>

<body>

    <h1>My Favourite Products</h1>
    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @forelse($favourites as $favourite)

        <div style="border:1px solid #ccc; padding:15px; margin-bottom:15px;">

            <h3>{{ $favourite->product->name }}</h3>

            <p>
                Category: {{ $favourite->product->category->name }}
            </p>

            <p>
                Supplier: {{ $favourite->product->company->company_name }}
            </p>

            <p>
                Price:
                {{ $favourite->product->price ?? 'Negotiable' }}
            </p>

            <a href="{{ route('buyer.products.show', $favourite->product->id) }}">
                View Product
            </a>
            <form method="POST" action="{{ route('buyer.favourites.destroy', $favourite->id) }}">
                @csrf
                @method('DELETE')

                <button type="submit">Remove from Favourites</button>
            </form>

        </div>

    @empty

        <p>You have not added any favourite products yet.</p>

    @endforelse

    {{ $favourites->links() }}

</body>

</html>
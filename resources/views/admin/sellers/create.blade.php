<h1>Add New Product</h1>

<form method="POST" action="{{ route('seller.products.store') }}">
    @csrf

    <label>Product Name</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <br><br>

    <label>Category</label>
    <select name="category_id" required>
        <option value="">Select Category</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    
    <br><br>

    <label>Description</label>
    <textarea name="description">{{ old('description') }}</textarea>

    <br><br>

    <label>Price (optional)</label>
    <input type="number" step="0.01" name="price" value="{{ old('price') }}">

    <br><br>

    <label>Minimum Order Quantity (MOQ)</label>
    <input type="number" step="0.01" name="moq" value="{{ old('moq') }}" required>

    <br><br>

    <label>Unit</label>
    <input type="text" name="unit" placeholder="e.g. Piece, Kg, Ton" value="{{ old('unit') }}" required>

    <br><br>

    <button type="submit">Submit Product</button>
</form>

@foreach($errors->all() as $error)
    <p style="color: red;">{{ $error }}</p>
@endforeach
<!DOCTYPE html>
<html>

<head>
    <title>Edit Product</title>
</head>

<body>

    <h1>Edit Product</h1>

    <form method="POST" action="{{ route('seller.products.update', $product->id) }}">

        @csrf
        @method('PUT')

        <label>Product Name</label><br>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <br><br>

        <label>Category</label><br>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Description</label><br>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <br><br>

        <label>Price</label><br>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}">

        <br><br>

        <label>Minimum Order Quantity</label><br>
        <input type="number" step="0.01" min="0.01" name="moq" value="{{ old('moq', $product->moq) }}" required>

        <br><br>

        <label>Unit</label><br>
        <input type="text" name="unit" value="{{ old('unit', $product->unit) }}" required>

        <br><br>

        <button type="submit">Update Product</button>

    </form>

    <a href="{{ route('seller.products.index') }}">Back to Products</a>

    @foreach($errors->all() as $error)
        <p style="color:red;">{{ $error }}</p>
    @endforeach

</body>

</html>
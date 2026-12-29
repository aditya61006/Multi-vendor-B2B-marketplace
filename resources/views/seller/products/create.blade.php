<!DOCTYPE html>
<html>

<head>
    <title>Add New Product</title>
</head>

<body>

    <h1>Add New Product</h1>

    <a href="{{ route('seller.products.index') }}">Back to My Products</a>

    <hr>

<form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
 @csrf
        <div>
            <label>Product Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Category</label><br>
            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                        
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Description</label><br>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <br>
        <div>
            <label>Product Images</label>
            <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp">
        </div>
        <br>

        <div>
            <label>Price (INR)</label><br>
            <input type="number" name="price" step="0.01" min="0" value="{{ old('price') }}">
            @error('price')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Minimum Order Quantity (MOQ)</label><br>
            <input type="number" name="moq" step="0.01" min="0.01" value="{{ old('moq') }}" required>
            @error('moq')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Unit</label><br>
            <input type="text" name="unit" placeholder="e.g. Piece, Kg, Ton" value="{{ old('unit') }}" required>
            @error('unit')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>
        <div>
            <label for="images">Upload Product Images</label>
            <input type="file" name="images[]" id="images" multiple accept=".jpg,.jpeg,.png,.webp">
            <small>You can upload up to 5 images (maximum 2 MB each).</small>
        </div>

        <button type="submit">Submit Product</button>

    </form>

</body>

</html>
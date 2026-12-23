<!DOCTYPE html>
<html>

<head>
    <title>Manage Categories</title>
</head>

<body>

    <h1>Manage Categories</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <div>
            <label>Category Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Parent Category</label>
            <select name="parent_id">
                <option value="">Main Category</option>

                @foreach ($parentCategories as $parent)
                    <option value="{{ $parent->id }}">
                        {{ $parent->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <button type="submit">Add Category</button>
    </form>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

<h2>Existing Categories</h2>
@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p style="color:red;">{{ $error }}</p>
    @endforeach
@endif

@foreach ($categories as $category)
    <div style="border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;">

        <strong>{{ $category->name }}</strong>
        <h3>Edit Category</h3>

        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $category->name }}" required>

            <select name="parent_id">
                <option value="">Main Category</option>

                @foreach ($parentCategories as $parent)
                    @if ($parent->id != $category->id)
                        <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endif
                @endforeach
            </select>

            <textarea name="description">{{ $category->description }}</textarea>

            <button type="submit">Update Category</button>
        </form>

        @if ($category->parent)
            — Parent: {{ $category->parent->name }}
        @else
            — Main Category
        @endif

        <p>Status: {{ $category->is_active ? 'Active' : 'Inactive' }}</p>

        <form method="POST" action="{{ route('admin.categories.toggle', $category->id) }}">
            @csrf
            @method('PATCH')
            <button type="submit">
                {{ $category->is_active ? 'Deactivate' : 'Activate' }}
            </button>
        </form>

        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure?')">
                Delete
            </button>
        </form>

    </div>
@endforeach

</body>

</html>

<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller  
{
    public function index()
    {
        $company = auth()->user()->company;

        abort_unless($company, 403, 'Company profile not found.');

        $products = $company->products()->latest()->get();

        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        $company = auth()->user()->company;

        abort_unless(
            $company && $company->approval_status === 'approved',
            403,
            'Your company must be approved before adding products.'
        );

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();        

        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request) 
    {
        $company = auth()->user()->company;

        abort_unless(
            $company && $company->approval_status === 'approved',
            403,
            'Your company must be approved before adding products.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'moq' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'string', 'max:50'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $category = Category::where('id', $validated['category_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $product = $company->products()->create([
            'category_id' => $category->id,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? null,
            'currency' => 'INR',
            'moq' => $validated['moq'],
            'unit' => $validated['unit'],
            'status' => 'pending',
            'is_available' => true,
        ]);
        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                $product->images()->create(['image_path' => $path,'is_primary' => $index === 0,'sort_order' => $index]);
            }
        }

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Product submitted for admin approval.');
    }

    public function edit(Product $product)
    {
        $company = auth()->user()->company;

        abort_unless(
            $company && $product->company_id === $company->id,
            403,
            'You cannot edit this product.'
        );

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $company = auth()->user()->company;

        abort_unless(
            $company && $product->company_id === $company->id,
            403,
            'You cannot update this product.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'moq' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'string', 'max:50'],
        ]);

        $category = Category::where('id', $validated['category_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $product->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'category_id' => $category->id,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] ?? null,
            'moq' => $validated['moq'],
            'unit' => $validated['unit'],
            'status' => 'pending',
        ]);

        return redirect()->route('seller.products.index')
            ->with('success', 'Product updated and submitted for approval.');
    }

    public function destroy(Product $product)
    {
        $company = auth()->user()->company;

        abort_unless(
            $company && $product->company_id === $company->id,
            403,
            'You cannot delete this product.'
        );

        $product->delete();

        return redirect()->route('seller.products.index')
            ->with('success', 'Product deleted successfully.');
    }

}
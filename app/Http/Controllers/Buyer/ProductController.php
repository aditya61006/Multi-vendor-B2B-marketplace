<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['company', 'category', 'images'])
            ->where('status', 'active')
            ->where('is_available', true)
            ->whereHas('company', function ($query) {
                $query->where('approval_status', 'approved');
            });

        // Search by product name
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('buyer.products.index', compact(
            'products',
            'categories'
        ));
    }

    public function show(Product $product)
    {
        abort_unless(
            $product->status === 'active'
            && $product->is_available
            && $product->company->approval_status === 'approved',
            404
        );

        $product->load(['company', 'category', 'images']);

        return view('buyer.products.show', compact('product'));
    }
}
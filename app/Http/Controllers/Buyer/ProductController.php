<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['company', 'category', 'images'])
            ->where('status', 'active')
            ->where('is_available', true)
            ->whereHas('company', function ($query) {
                $query->where('approval_status', 'approved');
            })
            ->latest()
            ->paginate(12);

        return view('buyer.products.index', compact('products'));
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
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['company.user', 'category'])
            ->latest()
            ->get();

        return view('admin.products.index', compact('products'));
    }

    public function updateStatus(Request $request, Product $product)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        // Only approve products from approved sellers
        if (
            $validated['status'] === 'active' &&
            $product->company->approval_status !== 'approved'
        ) {
            return back()->with(
                'error',
                'This seller is not approved. You cannot activate this product.'
            );
        }

        $product->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product status updated successfully.');
    }
}
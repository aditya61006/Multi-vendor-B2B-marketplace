<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Favourite;

class   FavouriteController extends Controller
{

    public function index()
    {
        $favourites = Favourite::with([
            'product.company',
            'product.category',
            'product.images'
        ])
            ->where('buyer_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('buyer.favourites.index', compact('favourites'));
    }
    public function store(Product $product)
    {
        abort_unless(
            $product->status === 'active'
            && $product->is_available
            && $product->company->approval_status === 'approved',
            404
        );

        Favourite::firstOrCreate([
            'buyer_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Product added to favourites.');
    }
    public function destroy(Favourite $favourite)
    {
        abort_unless(
            $favourite->buyer_id === auth()->id(),
            403,
            'You cannot remove another buyer favourite.'
        );

        $favourite->delete();

        return back()->with('success', 'Product removed from favourites.');
    }
}

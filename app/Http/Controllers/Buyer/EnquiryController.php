<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless(
            $product->status === 'active'
            && $product->is_available
            && $product->company->approval_status === 'approved',
            404
        );

        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:2000'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20'],
        ]);

        Enquiry::create([
            'buyer_id' => auth()->id(),
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'message' => $validated['message'],
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
            'status' => 'new',
        ]);

        return back()->with('success', 'Your enquiry has been sent successfully.');
    }
    public function index()
    {
        $enquiries = \App\Models\Enquiry::with([
            'product.company',
            'responses.seller'
        ])
            ->where('buyer_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('buyer.enquiries.index', compact('enquiries'));
    }
}
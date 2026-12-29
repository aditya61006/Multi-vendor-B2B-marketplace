<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::with(['buyer', 'product'])
            ->whereHas('product.company', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('seller.enquiries.index', compact('enquiries'));
    }

    public function respond(Request $request, Enquiry $enquiry)
    {
        abort_unless(
            $enquiry->product->company->user_id === auth()->id(),
            403,
            'You cannot respond to this enquiry.'
        );

        $validated = $request->validate([
            'response' => ['required', 'string', 'max:2000'],
        ]);

        $enquiry->responses()->create([
            'seller_id' => auth()->id(),    
            'response' => $validated['response'],
        ]);

        $enquiry->update([
            'status' => 'responded',
        ]);

        return back()->with('success', 'Your response has been sent.');
    }
}
<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::with([
            'buyer',
            'product.company',
            'responses.seller'
        ])
            ->latest()
            ->paginate(15);

        return view('admin.enquiries.index', compact('enquiries'));
    }
    public function updateStatus(Request $request, Enquiry $enquiry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,viewed,responded,closed'],
        ]);

        $enquiry->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Enquiry status updated successfully.');
    }
}
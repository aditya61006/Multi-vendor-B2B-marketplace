<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index()
    {
        $companies = Company::with('user')
            ->latest()
            ->get();

        return view('admin.sellers.index', compact('companies'));
    }

    public function updateStatus(Request $request, Company $company)
    {
        $validated = $request->validate([
            'approval_status' => ['required', 'in:approved,rejected,pending'],
        ]);

        $company->update([
            'approval_status' => $validated['approval_status'],
        ]);

        return redirect()
            ->route('admin.sellers.index')
            ->with('success', 'Seller status updated successfully.');
    }
}
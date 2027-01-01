<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function edit()
    {
        $company = auth()->user()->company;

        abort_unless($company, 403, 'Company profile not found.');

        return view('seller.company.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $company = auth()->user()->company;

        abort_unless($company, 403, 'Company profile not found.');

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('company-logos', 'public');
        }

        $company->update($validated);

        return back()->with('success', 'Company profile updated successfully.');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use App\Models\Product;
use App\Models\Enquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            $stats = [
                'total_users' => User::count(),
                'total_buyers' => User::where('role', 'buyer')->count(),
                'total_sellers' => User::where('role', 'seller')->count(),
                'total_companies' => Company::count(),
                'total_products' => Product::count(),
                'active_products' => Product::where('status', 'active')->count(),
                'total_enquiries' => Enquiry::count(),
            ];

            return view('dashboards.admin', compact('stats'));
        }

        if ($user->role === 'seller') {
            return view('dashboards.seller');
        }

        if ($user->role === 'buyer') {
            return view('dashboards.buyer');
        }

        abort(403, 'Unauthorized access.');
    }
}
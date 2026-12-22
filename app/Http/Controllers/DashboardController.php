<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => view('dashboards.admin'),
            'seller' => view('dashboards.seller'),
            'buyer' => view('dashboards.buyer'),
            default => abort(403, 'Unauthorized access'),
        };
    }
}
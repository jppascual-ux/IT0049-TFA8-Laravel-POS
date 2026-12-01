<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * GET /dashboard — the first page after logging in.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('dashboard', [
            'customerCount' => Customer::count(),
            'userCount' => User::count(),
            'latestCustomers' => Customer::latest()->take(5)->get(),
        ]);
    }
}

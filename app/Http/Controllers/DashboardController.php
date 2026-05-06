<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Admin dashboard — /admin/dashboard
    // Access is already enforced by middleware('role:admin')
    public function adminDashboard()
    {
        // Auth::user() returns the currently authenticated User model instance
        $user = Auth::user();
        return view('admin.dashboard', compact('user'));
    }

    // User dashboard — /user/dashboard
    // Access is already enforced by middleware('role:user')
    public function userDashboard()
    {
        $user = Auth::user();
        return view('user.dashboard', compact('user'));
    }
}
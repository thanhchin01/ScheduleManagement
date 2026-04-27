<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $pendingPartners = \App\Models\PartnerProfile::where('status', 'PENDING')->limit(5)->get();
        } catch (\Throwable $exception) {
            $pendingPartners = collect();
        }

        return view('admin.dashboard', compact('pendingPartners'));
    }

    public function logout(Request $request)
    {
        // Auth::guard('admin')->logout();
        return redirect()->route('admin.dashboard');
    }
}

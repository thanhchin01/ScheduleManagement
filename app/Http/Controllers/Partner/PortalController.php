<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class PortalController extends Controller
{
    public function dashboard(): View
    {
        return view('partner.dashboard.index');
    }

    public function venues(): View
    {
        return view('partner.venues.index');
    }

    public function bookings(): View
    {
        return view('partner.bookings.index');
    }

    public function products(): View
    {
        return view('partner.products.index');
    }

    public function promotions(): View
    {
        return view('partner.promotions.index');
    }

    public function reviews(): View
    {
        return view('partner.reviews.index');
    }

    public function payouts(): View
    {
        return view('partner.payouts.index');
    }
}

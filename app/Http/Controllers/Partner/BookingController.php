<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function index()
    {
        return view('partner.bookings.index');
    }
}

<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;

class PayoutController extends Controller
{
    public function index()
    {
        return view('partner.payouts.index');
    }
}

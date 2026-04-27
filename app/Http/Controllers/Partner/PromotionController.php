<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;

class PromotionController extends Controller
{
    public function index()
    {
        return view('partner.promotions.index');
    }
}

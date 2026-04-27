<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        return view('partner.products.index');
    }
}

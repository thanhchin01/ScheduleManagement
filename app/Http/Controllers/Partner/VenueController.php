<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;

class VenueController extends Controller
{
    public function index()
    {
        return view('partner.venues.index');
    }

    public function create()
    {
        return view('partner.venues.create');
    }

    public function edit($id)
    {
        return view('partner.venues.edit', compact('id'));
    }
}

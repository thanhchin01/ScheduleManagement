<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        return view('user.bookings.index');
    }

    public function create()
    {
        return view('user.bookings.create');
    }

    public function show($id)
    {
        return view('user.bookings.show', compact('id'));
    }
}

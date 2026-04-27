<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DisputeController extends Controller
{
    public function index()
    {
        return view('admin.disputes.index');
    }
}

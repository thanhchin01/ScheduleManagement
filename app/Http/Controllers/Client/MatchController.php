<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        return view('user.match.index');
    }

    public function create()
    {
        return view('user.match.create');
    }

    public function show($id)
    {
        return view('user.match.show', compact('id'));
    }
}

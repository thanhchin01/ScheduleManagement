<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class MatchPostController extends Controller
{
    public function index()
    {
        return view('admin.matchposts.index');
    }
}

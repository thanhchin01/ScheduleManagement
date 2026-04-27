<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Mock data cho giao diện
        $nearbyVenues = \App\Models\Service::with(['location'])->limit(4)->get();
        $matchPosts = \App\Models\MatchPost::with(['service.location'])->limit(3)->get();
        
        return view('user.home', compact('nearbyVenues', 'matchPosts'));
    }
}

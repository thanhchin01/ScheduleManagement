<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\VenueService;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    protected $venueService;

    public function __construct(VenueService $venueService)
    {
        $this->venueService = $venueService;
    }

    public function index(Request $request)
    {
        $services = $this->venueService->search($request->all());
        return view('user.venues.index', compact('services'));
    }

    public function show($id)
    {
        // Thực tế nên dùng Route Model Binding
        $service = \App\Models\Service::with(['location', 'reviews.user', 'products'])->findOrFail($id);
        return view('user.venues.show', compact('service'));
    }
}

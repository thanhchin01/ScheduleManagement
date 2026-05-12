<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class VenueController extends Controller
{
    public function show(int $id): View
    {
        return view('user.venues.show', [
            'id' => $id,
            'slots' => [
                ['06:00', '120.000d'],
                ['07:00', '120.000d'],
                ['08:00', 'Da dat'],
                ['17:00', '280.000d'],
                ['18:00', '320.000d'],
                ['19:00', '320.000d'],
                ['20:00', '280.000d'],
                ['21:00', '220.000d'],
            ],
        ]);
    }
}

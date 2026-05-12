<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class SearchController extends Controller
{
    public function index(): View
    {
        return view('user.search.index', [
            'venues' => $this->demoVenues(),
        ]);
    }

    private function demoVenues(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'San bong Kim Hoa',
                'type' => 'Bong da 5 nguoi',
                'district' => 'Quan 1',
                'rating' => '4.8',
                'reviews' => 126,
                'price' => '280.000d/gio',
                'image' => 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=900&q=80',
                'features' => ['Bai xe', 'Den LED', 'Nuoc uong'],
            ],
            [
                'id' => 2,
                'name' => 'Victory Badminton Hall',
                'type' => 'Cau long',
                'district' => 'Thu Duc',
                'rating' => '4.7',
                'reviews' => 89,
                'price' => '120.000d/gio',
                'image' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80',
                'features' => ['Phong thay do', 'Thue vot', 'May lanh'],
            ],
            [
                'id' => 3,
                'name' => 'Pickleball Central',
                'type' => 'Pickleball',
                'district' => 'Quan 7',
                'rating' => '4.9',
                'reviews' => 54,
                'price' => '180.000d/gio',
                'image' => 'https://images.unsplash.com/photo-1628102648141-02b96b089d35?auto=format&fit=crop&w=900&q=80',
                'features' => ['San moi', 'HLV', 'Cafe'],
            ],
            [
                'id' => 4,
                'name' => 'Thang Loi Sports Club',
                'type' => 'Da mon',
                'district' => 'Quan 3',
                'rating' => '4.6',
                'reviews' => 211,
                'price' => '150.000d/gio',
                'image' => 'https://images.unsplash.com/photo-1518604666860-9ed391f76460?auto=format&fit=crop&w=900&q=80',
                'features' => ['24/7', 'Combo nuoc', 'Gan trung tam'],
            ],
        ];
    }
}

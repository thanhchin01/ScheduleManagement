<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Logic lấy thống kê doanh thu, lịch hôm nay cho partner
        return view('partner.dashboard');
    }
}

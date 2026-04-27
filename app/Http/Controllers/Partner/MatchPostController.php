<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MatchPostController extends Controller
{
    public function index()
    {
        // Thực tế sẽ lấy bài đăng liên quan đến các sân của Partner này
        return view('partner.match-posts.index');
    }
}

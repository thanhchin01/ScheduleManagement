<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PartnerController extends Controller
{
    public function index()
    {
        // Tạo dữ liệu mẫu cho danh sách đối tác
        $items = collect([
            (object)[
                'id' => 1,
                'name' => 'Công ty TNHH Thể thao Việt',
                'username' => 'sportviet_owner',
                'email' => 'contact@sportviet.vn',
                'phone' => '0243123456',
                'status' => 'active',
                'avatar' => null,
                'created_at' => now()->subMonths(5),
                'venues_count' => 3
            ],
            (object)[
                'id' => 2,
                'name' => 'Chủ sân Nguyễn Hoàng',
                'username' => 'hoang_san_bong',
                'email' => 'hoangnh@gmail.com',
                'phone' => '0905556667',
                'status' => 'active',
                'avatar' => null,
                'created_at' => now()->subMonths(2),
                'venues_count' => 1
            ]
        ]);

        $users = new LengthAwarePaginator($items, $items->count(), 10);
        $users->withPath(route('admin.partners.index'));

        return view('admin.layouts.partner.index', compact('users'));
    }

    public function toggle($id) { return back()->with('success', 'Đã cập nhật trạng thái đối tác'); }
    public function destroy($id) { return back()->with('success', 'Đã xóa hồ sơ đối tác'); }
}

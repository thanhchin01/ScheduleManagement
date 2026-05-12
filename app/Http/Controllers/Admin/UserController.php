<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{
    public function index()
    {
        $items = collect([
            (object)[
                'id' => 1,
                'name' => 'Nguyễn Văn Anh',
                'username' => 'anhnv123',
                'email' => 'anhnv@gmail.com',
                'phone' => '0981112223',
                'status' => 'active',
                'avatar' => null,
                'created_at' => now()->subMonths(1)
            ],
            (object)[
                'id' => 2,
                'name' => 'Trần Thị Mai',
                'username' => 'maitt_sport',
                'email' => 'maitt@yahoo.com',
                'phone' => '0919998887',
                'status' => 'active',
                'avatar' => null,
                'created_at' => now()->subWeeks(2)
            ]
        ]);

        $users = new LengthAwarePaginator($items, $items->count(), 10);
        $users->withPath(route('admin.users.index'));

        return view('admin.layouts.customer.index', compact('users'));
    }

    public function toggle($id) { return back()->with('success', 'Đã cập nhật trạng thái khách hàng'); }
    public function destroy($id) { return back()->with('success', 'Đã xóa tài khoản khách hàng'); }
}

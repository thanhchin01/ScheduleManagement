<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index'); // Bạn cần tạo view này hoặc tôi sẽ tạo sau
    }

    public function show($id)
    {
        return view('admin.users.show', compact('id'));
    }

    public function destroy($id)
    {
        return redirect()->back()->with('success', 'Xóa người dùng thành công');
    }
}

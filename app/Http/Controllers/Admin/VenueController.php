<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index()
    {
        return view('admin.venues.index');
    }

    public function create()
    {
        return view('admin.venues.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        return redirect()->route('admin.venues.index')->with('success', 'Tạo sân thành công');
    }

    public function show($id)
    {
        return view('admin.venues.show', compact('id'));
    }

    public function edit($id)
    {
        return view('admin.venues.edit', compact('id'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        return redirect()->route('admin.venues.index')->with('success', 'Cập nhật sân thành công');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.venues.index')->with('success', 'Xóa sân thành công');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        return view('admin.partners.index');
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        return redirect()->route('admin.partners.index')->with('success', 'Tạo đối tác thành công');
    }

    public function show($id)
    {
        return view('admin.partners.show', compact('id'));
    }

    public function edit($id)
    {
        return view('admin.partners.edit', compact('id'));
    }

    public function update(\Illuminate\Http\Request $request, $id)
    {
        return redirect()->route('admin.partners.index')->with('success', 'Cập nhật đối tác thành công');
    }

    public function destroy($id)
    {
        return redirect()->route('admin.partners.index')->with('success', 'Xóa đối tác thành công');
    }
}

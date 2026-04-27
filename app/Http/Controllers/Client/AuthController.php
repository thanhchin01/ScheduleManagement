<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('user.auth.login');
    }

    public function showRegister()
    {
        return view('user.auth.register');
    }

    public function login(\Illuminate\Http\Request $request)
    {
        // Logic đăng nhập
        return redirect()->route('home')->with('success', 'Đăng nhập thành công');
    }

    public function register(\App\Http\Requests\Client\RegisterRequest $request)
    {
        // Logic đăng ký
        return redirect()->route('login')->with('success', 'Đăng ký thành công, vui lòng đăng nhập');
    }

    public function logout()
    {
        \Illuminate\Support\Facades\Auth::logout();
        return redirect()->route('home');
    }
}

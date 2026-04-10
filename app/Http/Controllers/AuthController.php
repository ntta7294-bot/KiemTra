<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_id')) {
            return redirect('/classrooms');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng'])->withInput();
        }

        session()->put('user_id', $user->id);
        session()->put('user_name', $user->name);

        return redirect('/classrooms');
    }

    public function showRegister()
    {
        if (session()->has('user_id')) {
            return redirect('/classrooms');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        session()->put('user_id', $user->id);
        session()->put('user_name', $user->name);

        return redirect('/classrooms');
    }

    public function logout()
    {
        session()->forget(['user_id', 'user_name']);

        return redirect('/login')->with('success', 'Bạn đã đăng xuất thành công.');
    }
}

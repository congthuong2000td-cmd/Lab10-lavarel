<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'admin_email' => ['required', 'email'],
            'admin_password' => ['required', 'string'],
        ]);

        $admin = Admin::where('admin_email', $credentials['admin_email'])->first();

        if (!$admin || !Hash::check($credentials['admin_password'], $admin->admin_password)) {
            return back()->withInput($request->only('admin_email'))
                ->with('error', 'Email hoặc mật khẩu không chính xác.');
        }

        $request->session()->regenerate();
        $request->session()->put([
            'admin_id' => $admin->admin_id,
            'admin_name' => $admin->admin_name,
            'admin_email' => $admin->admin_email,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Đăng nhập thành công.');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_name', 'admin_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Bạn đã đăng xuất.');
    }
}

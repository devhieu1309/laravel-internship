<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Admin luôn redirect đến dashboard
            if ($user->isAdmin()) {
                return redirect()->route('dashboard.index')
                    ->with('success', 'Đăng nhập thành công! Chào mừng bạn trở lại.');
            }
            
            // User thường redirect đến danh sách sản phẩm
            return redirect()->route('admin.products.index')
                ->with('success', 'Đăng nhập thành công! Chào mừng bạn trở lại.');
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không chính xác. Vui lòng thử lại!',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();
        
        // Tạo user mới
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()->route('login')
            ->with('success', 'Đăng ký thành công! Vui lòng đăng nhập để tiếp tục.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
 
        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
 
        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất thành công.');
    }
}

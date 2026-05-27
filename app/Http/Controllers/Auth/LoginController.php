<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoginController extends Controller
{
    // Hàm bổ trợ để lấy route theo Role (Dùng chung cho cả Login và Redirect khi đã login)
    private function getRedirectRoute($user)
    {
        // Chiến sĩ vào khu vực học tập
        if ($user->isChienSi()) {
            return route('chiensi.dashboard');
        }

        // Cán bộ và Admin vào Dashboard quản lý
        if ($user->isCanBo() || $user->isAdmin()) {
            return route('canbo.dashboard');
        }

        return '/login'; // Mặc định nếu không thuộc role nào
    }

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect($this->getRedirectRoute(Auth::user()));
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Vui lòng nhập tài khoản quân nhân.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::attempt(array_merge($credentials, ['status' => 'ACTIVE']), $request->filled('remember'))) {

            /** @var \App\Models\User $user */
            $user = Auth::user();
            $user->update([
                'last_login' => Carbon::now()
            ]);

            $request->session()->regenerate();

            // Chuyển hướng dựa trên Role
            return redirect()->intended($this->getRedirectRoute($user))
                ->with('success', 'Chào mừng quân nhân ' . $user->full_name . ' trở lại hệ thống.');
        }

        return back()->withErrors([
            'username' => 'Thông tin đăng nhập không chính xác hoặc tài khoản bị khóa.',
        ])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

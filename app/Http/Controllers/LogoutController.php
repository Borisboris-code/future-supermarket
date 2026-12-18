<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        // 登出所有Guard
        Auth::guard('customer')->logout();
        Auth::guard('admin')->logout();

        // 清除訪客Session
        $request->session()->forget(['is_guest', 'login_user', 'customer_id']);

        // 讓目前的Session失效，並重新產生 Token (安全性建議)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', '您已成功登出，期待下次光臨！');
    }
}
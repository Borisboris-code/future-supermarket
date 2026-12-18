<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 搭配模型，方便進行資料比對
use App\Models\Customer;
use App\Models\Admin;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('login'); // 如果是GET直接去入登入頁面不執行下面的程式
        }
    
        // 「非會員點餐」登入判斷
        if ($request->has('guest_order')) {
            session([
                'is_guest' => true,
                'login_user' => '訪客',
                'customer_id' => null
            ]);
            return redirect()->route('meals.menu')->with('success', '歡迎光臨，您目前是「訪客點餐」');
        }

        // 登入資料驗證
        $verify = $request->validate([
            'phone' => ['required', 'digits:10', 'starts_with:09'],
            'password' => ['required', 'min:6'],
            //必須要填寫的欄位
        ]);

        //「管理員」登入判斷
        if (
            Auth::guard('admin')->attempt([
                'admin_phone' => $verify['phone'],
                'password' => $verify['password']
            ])
        ) {
            $request->session()->regenerate(); // 安全性：重新產生 Session ID
            return redirect()->intended(route('admin.index'))->with('success', '「管理員」登入成功，歡迎您');
        }

        //「一般會員」登入判斷
        if (
            Auth::guard('customer')->attempt([
                'phone' => $verify['phone'],
                'password' => $verify['password']
            ])
        ) {
            $user = Auth::guard('customer')->user();
            $request->session()->regenerate();
            return redirect()->intended(route('meals.menu'))->with('success', "「會員」登入成功，{$user->name} 歡迎您");
        }

        // 如果都判斷失敗，回傳錯誤訊息
        return back()
            ->withInput($request->only('phone'))
            ->with(
                'error',
                '手機號碼或密碼錯誤，請重新嘗試',
            );
    }

    //會員註冊超連結
    // public function register()
    // {
    //     return view('register');
    // }

    // //管理員註冊超連結
    // public function register_admin()
    // {
    //     return view('register_admin');
    // }

    //會員註冊表單處理
    public function store(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('register');
        }

        $validated = $request->validate([
            'phone' => 'required|digits:10|starts_with:09|unique:customers,phone',
            'password' => 'required|min:6|confirmed',
        ], [
            'phone.required' => '請輸入手機號碼',
            'phone.digits' => '手機號碼必須是 10 位數',
            'phone.starts_with' => '手機號碼必須是 09 開頭',
            'phone.unique' => '此手機號碼已經被註冊過囉',

            'password.required' => '請輸入密碼',
            'password.min' => '密碼長度至少要6個字',
            'password.confirmed' => '確認密碼與密碼不一致',
        ]);

        Customer::create([
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            // 只有驗證成功的值，才會被存入到$validated陣列裡
        ]);

        return redirect()->route('login')->with('success', '註冊成功，請登入！');
    }

    //管理員註冊表單處理
    public function store_admin(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('register_admin');
        }

        $validated = $request->validate([
            'name' => 'required|max:10',
            'admin_phone' => 'required|digits:10|unique:admins,admin_phone',
            'password' => 'required|min:6|confirmed',
        ]);

        Admin::create([
            'name' => $validated['name'],
            'admin_phone' => $validated['admin_phone'],
            'password' => $validated['password'], 
        ]);

        return redirect()->route('login')->with('success', '管理員註冊成功！');
    }
}
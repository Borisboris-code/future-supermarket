<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal; 
use Illuminate\Support\Facades\Auth;

class MealController extends Controller
{
    public function menu()
    {
        // 檢查登入狀態 
        if (!Auth::guard('customer')->check() && !Auth::guard('admin')->check() && !session('is_guest')) {
            return redirect()->route('login')->with('error', '請先登入後再開始點餐喔！');
        }

        // 取得所有商品資料
        $items = Meal::all();

        return view('meals.menu', compact('items'));
    }
}
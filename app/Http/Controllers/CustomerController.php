<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer; // 記得引入會員模型

class CustomerController extends Controller
{
    // 慣例命名：用 index 來代表「列表」頁面
    public function index()
    {
        // 抓取所有會員，並「預先載入」他們的訂單紀錄，避免 N+1 查詢效能問題
        $customers = Customer::with('orders')->get();

        return view('admin.search_customer', compact('customers'));
    }
}
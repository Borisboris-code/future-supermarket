<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // 管理者後台 (主選單)

    public function index()
    {
        // 如果要顯示「今日訂單數」或「待處理事項」，可以在這裡抓資料
        return view('admin.index');
    }

    public function customerData()
    {
        return view('admin.search_customer');
    }

    public function productManagement()
    {
        return view('admin.products');
    }

}
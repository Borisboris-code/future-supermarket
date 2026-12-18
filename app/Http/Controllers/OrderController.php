<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 訂單查詢頁面
    public function orderRecords(Request $request)
    {
        // A. 接收參數 (取代 $_GET)
        $start = $request->query('start');
        $end = $request->query('end');

        $orders = collect(); // 先準備一個空的盒子
        $total_sum = 0;

        // B. 如果有收到日期，才開始抓資料
        if ($start && $end) {
            $startTime = $start . " 00:00:00";
            $endTime = $end . " 23:59:59";

            // Eloquent：取代 JOIN 與 WHERE SQL
            $orders = Order::with(['details.product'])
                ->whereBetween('created_at', [$startTime, $endTime])
                ->orderBy('created_at', 'DESC')
                ->get();

            $total_sum = $orders->sum('total');
        }

        // E. 送出餐點：把資料丟給 Blade
        return view('admin.order_search_range', compact('orders', 'total_sum'));
    }

    // 訂單刪除設定
    public function destroyOrder($id)
    {
        $order = Order::find($id);

        if ($order) {
            // 刪除訂單明細
            $order->details()->delete();
            // 刪除訂單主檔
            $order->delete();

            return back()->with('success', "訂單 #{$id} 已成功刪除");
        }

        return back()->with('error', '找不到該筆訂單');
    }

    // 訂單列印設定
    public function orderDetail($order_id)
    {
        // 抓取單筆訂單，並載入明細與產品名稱
        $order = Order::with(['details.product'])->find($order_id);

        if (!$order) {
            return redirect()->route('admin.order_search_range')->with('error', '找不到該筆訂單');
        }

        return view('admin.order_detail', compact('order'));
    }

}
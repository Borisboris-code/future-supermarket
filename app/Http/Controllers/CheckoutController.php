<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Meal;
use App\Models\Customer;
use Illuminate\Support\Facades\DB; //資料庫工具
use Illuminate\Support\Facades\Auth; //身分驗證 

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session()->get('cart', []);
        $tableNumber = session('tableNumber', 0);

        if (empty($cart)) {
            return redirect()->route('meals.menu')->with('error', '購物車是空的！');
        }

        // 開啟交易模式
        DB::beginTransaction();

        try {
            // 生成訂單編號 
            $orderId = date("YmdHis"); 
            $totalPrice = collect($cart)->sum('price');
            
            // 計算內用杯折扣 
            $internalCupCount = 0;
            foreach ($cart as $item) {
                if (isset($item['custom_options']['internal_cup'])) {
                    $internalCupCount += intval($item['custom_options']['internal_cup']);
                }
            }
            $discount = $internalCupCount * 5;
            $finalTotal = $totalPrice - $discount;

            // 寫入訂單
            $order = Order::create([
                'order_id'     => $orderId,
                'customer_id'  => Auth::guard('customer')->id() ?? session('customer_id'),
                'internal_cup' => $internalCupCount,
                'discount'     => $discount,
                'total'        => $finalTotal,
                'table_id'     => $tableNumber,
                'created_at'   => now(),
            ]);

            // 處理訂單明細
            foreach ($cart as $item) {
                // 客製化標籤
                $customText = "";
                if (!empty($item['custom_options'])) {
                    $labels = [
                        'egg' => '加蛋', 'flavor' => '口味', 'sauce' => '醬料', 
                        'drink' => '飲料', 'pancake_flavor' => '抓餅口味',
                        'noodle_size' => '份量', 'noodle_thickness' => '麵條粗細', 
                        'internal_cup' => '內用杯', 'temperature' => '溫度'
                    ];

                    foreach ($item['custom_options'] as $key => $value) {
                        $label = $labels[$key] ?? $key;
                        if ($key == 'egg') {
                            $valText = ($value == 'on' || $value == '1') ? '是' : '否';
                            $customText .= "{$label}：{$valText}\n ";
                        } else {
                            $customText .= "{$label}：{$value}\n ";
                        }
                    }
                }

                $fullRemark = trim(($item['remark'] ?? "") . "\n" . $customText);

                // 寫入明細
                OrderDetail::create([
                    'order_id'   => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'remark'     => $fullRemark,
                ]);

                //庫存數量的設定不夠完善，暫停使用
                // 執行扣庫存 
                // Meal::where('product_id', $item['product_id']) //鎖定產品資料庫同id產品
                //     ->where('stock', '>=', $item['quantity']) //判斷是否還有存貨
                //     ->decrement('stock', $item['quantity']); //有的話存貨減一
            }

            // 會員點數設定(滿百元就送一點) 
            $user = Auth::guard('customer')->user();
            if ($user) {
                $pointsEarned = floor($finalTotal / 100);
                if ($pointsEarned > 0) {
                    $user->increment('points', $pointsEarned);
                }
            }

            // 提交並清空購物車內容
            DB::commit();
            session()->forget('cart');
            
            // 傳遞訂單編號
            return redirect()->route('checkout.success')->with('order_id', $orderId);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', '結帳失敗：' . $e->getMessage());
        }
    }

    public function success()
    {
        $orderId = session('order_id');

        if (!$orderId) {
            return redirect()->route('meals.menu')->with('error', '訂單已過期。');
        }

        // 載入關聯資料 (找到model中details product這兩個指定方法)
        $order = Order::with('details.product')->where('order_id', $orderId)->first();

        return view('checkout_success', compact('order'));
    }
}
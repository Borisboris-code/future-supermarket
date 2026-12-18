<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal; 

class CartController extends Controller
{
    public function index()
    {
        // 讀取購物車Session
        $cart = session()->get('cart', []);

        // 初始化對照表
        $productMap = [];

        if (!empty($cart)) {
            // 去重複重複的ID
            $productIds = array_unique(array_column($cart, 'product_id'));

            // 取得資料欄位中('product_id')有購買的產品ID
            // keyBy：把產品資料中的ID作為鍵值方便後續取得
            $productMap = Meal::whereIn('product_id', $productIds)
                ->get()
                ->keyBy('product_id');
        }

        // 總金額計算
        $total = collect($cart)->sum('price');

        return view('cart', [
            'cart' => $cart,
            'productMap' => $productMap,
            'total' => $total,
            'tableNumber' => session('tableNumber', 0)
        ]);
    }

    public function add(Request $request)
    {
        // 資料驗證
        $validated = $request->validate([
            'product_id' => 'required|exists:products,product_id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric',
        ]);

        // 獲取非固定餐點資訊
        $productId = $request->input('product_id');
        $quantity = intval($request->input('quantity', 1));
        $price = floatval($request->input('price', 0));
        $remark = trim($request->input('remark', ''));

        // 從資料庫獲取固定餐品資訊
        $meal = Meal::find($productId);
        $name = $meal ? $meal->name : '商品異常，請詢問櫃檯';

        // 客製化選項
        $customOptions = $request->only([
            'egg',
            'flavor',
            'sauce',
            'drink',
            'pancake_flavor',
            'noodle_size',
            'noodle_type',
            'free_range_egg',
            'internal_cup',
            'temperature',
            'noodle_thickness'
        ]);
        // 過濾空值
        $customOptions = array_filter($customOptions);

        // 單項商品陣列，固定不變的資料(圖片、category)直接透過資料表取得
        $item = [
            'product_id' => $productId,
            'name' => $name,
            'image' => $meal->image ?? '',
            'price' => $price,
            'quantity' => $quantity,
            'remark' => $remark,
            'category' => $meal->category ?? '',
            'custom_options' => $customOptions,
            'table_number' => session('tableNumber', 0)
        ];

        // 更新Session購物車
        $cart = session()->get('cart', []);
        $cart[] = $item;
        session()->put('cart', $cart);

        return redirect()->route('meals.menu')->with('success', "【{$name}】已成功加入購物車！");
    }

    public function remove(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect()->route('meals.menu')->with('warning', '非法操作：請透過正常路徑移除商品！');
        }
        // 取得要刪除的編號
        $index = $request->input('index');

        // 獲取目前的購物車
        $cart = session()->get('cart', []);

        if (isset($cart[$index])) {
            // array_splice：刪掉資料後， 後續的資料往前補位，避免陣列產生空洞
            array_splice($cart, $index, 1);
            session()->put('cart', $cart);

            return redirect()->back()->with('success', '商品已從購物車移除');
        }

        return redirect()->back()->with('error', '移除失敗，找不到該商品');
    }
}
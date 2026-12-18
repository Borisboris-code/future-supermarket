<?php

use App\Http\Controllers\QrcodeController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LogoutController;
use Illuminate\Support\Facades\Route;

// --------桌號qrcode建立--------
Route::get('qrcode/generate', [QrcodeController::class, 'generateTables']);
Route::get('table/order/{id}', [TableController::class, 'setTableSession']);

// --------點餐頁面--------
Route::get('meals/menu', [MealController::class, 'menu'])->name('meals.menu');

// --------註冊頁面--------
// Route::get('register', [AuthController::class, 'register'])->name('register'); 
Route::match(['get','post'], 'register', [AuthController::class, 'store'])->name('register'); // 會員註冊表單處理

// Route::get('register/admin', [AuthController::class, 'register_admin'])->name('register_admin'); 
Route::match(['get','post'], 'register/admin', [AuthController::class, 'store_admin'])->name('register_admin'); //管理員註冊頁面

// --------登出、入頁面--------
Route::match(['get','post'], 'meals/login', [AuthController::class, 'login'])->name('login'); // 登入頁面
Route::post('meals/logout', [LogoutController::class, 'logout'])->name('logout'); // 登出頁面

// --------管理員訂單確認頁面(檢測用)--------
// Route::post('member_profile', [MemberController::class, 'profile'])->name('profile'); 

// // --------購物車處理頁面--------
Route::get('cart', [CartController::class, 'index'])->name('cart.index'); // 查看購物車
Route::post('cart/add', [CartController::class, 'add'])->name('cart.add'); // 加入購物車
Route::match(['get', 'post'],'cart/remove', [CartController::class, 'remove'])->name('cart.remove'); // 刪除購物車商品

// --------結帳處理--------
Route::post('checkout', [CheckoutController::class, 'index'])->name('checkout.index'); // 確認訂單
Route::get('checkout/success', [CheckoutController::class, 'success'])->name('checkout.success'); // 結帳成功畫面

// --------管理者相關設定--------
Route::get('admin', [AdminController::class, 'index'])->name('admin.index')->middleware('auth:admin'); // 進入管理員頁面

Route::get('admin/order_search_range', [OrderController::class, 'orderRecords'])->name('admin.order_search_range');   // 訂單紀錄
Route::get('admin/order/delete/{id}', [OrderController::class, 'destroyOrder'])->name('admin.order.delete'); // 刪除訂單
Route::get('admin/order/detail/{order_id}', [OrderController::class, 'orderDetail'])->name('admin.order_detail'); // 列印訂單明細

Route::get('admin/search_customer', [CustomerController::class, 'index'])->name('admin.search_customer'); // 會員資料
// Route::get('admin/products', [AdminController::class, 'productManagement'])->name('admin.products'); // 商品管理

Route::get('/', function () {
    return view('welcome');
});

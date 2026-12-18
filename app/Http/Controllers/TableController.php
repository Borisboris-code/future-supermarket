<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TableController extends Controller
{
    // 設置桌號並跳轉
    public function setTableSession($id = 0)
    {
        if ($id < 1 || $id > 9) {
        $id = 0; 
    }
        session(['tableNumber' => $id]);

        return redirect('meals/login');
    }

    // 取得目前桌號
    public function getTableNumber()
    {
        return session('tableNumber', 0); //如果沒有桌號預設為0
    }
}
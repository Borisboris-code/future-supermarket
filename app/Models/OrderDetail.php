<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $table = 'order_details';

    public $timestamps = false;

    protected $primaryKey = 'order_detail_id';

    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'price', 
        'remark'
    ];


    //這筆明細「屬於」哪張訂單
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    
    // 關聯設定：這筆明細「屬於」哪一個產品
    
    public function product()
    {
        return $this->belongsTo(Meal::class, 'product_id', 'product_id');
    }
}
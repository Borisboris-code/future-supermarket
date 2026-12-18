<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    // 主鍵不是自動跳號的整數
    public $incrementing = false;

    // order_id 是字串型別
    protected $keyType = 'string';

    protected $fillable = [
        'order_id', 
        'customer_id', 
        'internal_cup', 
        'discount', 
        'total', 
        'table_id',
        'created_at' 
    ];

    const UPDATED_AT = null; 

 
    //一筆訂單有多個明細
    public function details()
    {
        // 對應到 OrderDetail 模型
        return $this->hasMany(OrderDetail::class, 'order_id', 'order_id');
    }
}
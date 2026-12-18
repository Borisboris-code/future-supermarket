<?php

namespace App\Models;
// $Authenticatable = Model + 登入驗證功能
use Illuminate\Foundation\Auth\User as Authenticatable;
// use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable; //接收通知進行資料確認

class Customer extends Authenticatable
{
    use Notifiable; //通知使用
    protected $table = 'customers';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name', 'gender', 'birthday', 'phone', 'email', 
        'address', 'department', 'student_id', 'password', 'points'
    ];

    const UPDATED_AT = null;

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'birthday' => 'date',   // 生日自動轉成日期格式
        'points'   => 'integer', // 確保點數一定是整數
    ];

    // 一個會員擁有多張訂單
    public function orders()
    {
        // hasMany(關聯模型, '外鍵', '主鍵')
        return $this->hasMany(Order::class, 'customer_id', 'id')->orderBy('created_at', 'desc');
    }
}
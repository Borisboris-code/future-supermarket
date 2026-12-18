<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;
    protected $table = 'admins';

    protected $primaryKey = 'admin_id';

    protected $fillable = ['admin_phone', 'password', 'name'];

    public $timestamps = false;

    // 讓密碼在網站上完全看不到
    protected $hidden = [
        'password',
    ];

    // laravel自動處理密碼雜湊
    protected $casts = [
        'password' => 'hashed', 
    ];
    
}
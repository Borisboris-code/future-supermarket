<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'name', 
        'price', 
        'image', 
        'category', 
        'stock'
    ];

    public $timestamps = false; 
}
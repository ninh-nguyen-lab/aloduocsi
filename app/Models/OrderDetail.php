<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'o_id',
        'p_id',
        'qty',
        'price'
    ];

    public function order()
    {
        return $this->hasOne(Order::class, 'id', 'o_id');
    }
    
    public function product()
    {
        return $this->hasOne(Product::class, 'id', 'p_id');
    }
}

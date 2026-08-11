<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'price'
    ];


    // 🔹 เพิ่ม relation กับ Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 🔹 relation กับ Order (ถ้าจำเป็น)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}


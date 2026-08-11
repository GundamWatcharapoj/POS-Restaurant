<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products'; // ชื่อตาราง

    protected $fillable = [
        'name',
        'category',
        'price',
        'image',
        'created_at',
        'updated_at',
        'note',
        'status'
    ];

    public $timestamps = true;
}

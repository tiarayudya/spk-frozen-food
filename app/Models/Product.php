<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'tb_produk';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'category',
        'currentStock',
        'salesSpeed',
        'shelfLife',
        'price',
        'photo',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'tb_kategori';

    public $timestamps = false;

    protected $fillable = [
        'name',
    ];
}

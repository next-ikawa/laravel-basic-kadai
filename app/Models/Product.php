<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // 今後、データの登録・更新（createやupdate）を行う場合に備えて指定しておく設定
    protected $fillable = [
        'product_name',
        'price',
        'vendor_code',
    ];
}

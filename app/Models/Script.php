<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Script extends Model
{
    use HasFactory;

        // これを追加
    protected $fillable = ['type', 'title', 'content', 'order'];

}

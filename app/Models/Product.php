<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 
        'price', 
        'quantity', 
        'category', 
        'img_album', 
        'img_desc', 
        'img_group'
    ];
    use HasFactory;
}

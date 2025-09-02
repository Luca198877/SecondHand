<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Product extends Model
{
    //
    use HasFactory, Notifiable;
    protected $fillable = [ // campi che possono essere riempiti
        'product_image', 
        'brand',
        'model',
        'category',
        'price',
    ];
}

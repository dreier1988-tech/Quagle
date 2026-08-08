<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [

        'name',

        'slug',

        'description',

        'category',

        'price',

        'stock',

        'image',

        'featured'

    ];
}
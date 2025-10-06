<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Specify which fields can be mass-assigned (important for create/update)
    protected $fillable = [
        'name',
        'sku',
        'price',
        'status',
        'image',
    ];
}

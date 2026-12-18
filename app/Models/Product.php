<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'price',
        'stock',
        'description',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    public const CATEGORIES = [
        'Pakaian',
        'Aksesoris',
        'Alat Tulis',
        'Lainnya',
    ];
}

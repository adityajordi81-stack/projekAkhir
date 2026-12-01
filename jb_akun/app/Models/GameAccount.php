<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'game',
    'title',
    'description',
    'rank',
    'level',
    'skins_count',
    'price',
    'seller_name',
    'seller_rating',
    'seller_sales',
    'image_url',
    'platform',
    'is_featured',
    'is_available',
])]
class GameAccount extends Model
{
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'level' => 'integer',
            'skins_count' => 'integer',
            'seller_rating' => 'decimal:1',
            'seller_sales' => 'integer',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
        ];
    }
}

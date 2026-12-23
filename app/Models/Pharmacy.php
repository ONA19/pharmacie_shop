<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pharmacy extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'distance_label',
        'address',
        'is_open',
        'is_24h',
        'rating',
        'reviews_count',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'is_24h' => 'boolean',
            'rating' => 'float',
            'reviews_count' => 'integer',
        ];
    }
}

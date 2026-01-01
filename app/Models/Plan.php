<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'slug', 'price_monthly', 'price_yearly', 'features'];

    protected $casts = [
        'features' => 'array', // JSON to Array automatically
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
    ];
}

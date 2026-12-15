<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChargeIndicator extends Model
{
    protected $fillable = [
        'name',
        'category',
        'default_amount',
        'description',
        'is_active',
    ];

    protected $casts = [
        'default_amount' => 'float',
        'is_active' => 'boolean',
    ];
}
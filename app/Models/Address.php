<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'full_address',
        'house_number',
        'road',
        'locality',
        'city',
        'district',
        'state',
        'postal_code',
        'country',
        'latitude',
        'longitude',
        'is_favorite',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_favorite' => 'boolean',
    ];
}
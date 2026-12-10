<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'city_address',
        'quantities',
        'quantity',
        'total',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'quantities' => 'array',
        ];
    }
}

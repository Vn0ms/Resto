<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'items',
        'total_price',
        'payment_method',
        'payment_status',
        'payment_proof',
        'status',
        'notes'
    ];

    protected $casts = [
        'items' => 'array',
        'total_price' => 'integer',
    ];
}

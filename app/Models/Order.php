<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'user_name', 'user_email', 'items', 'total_amount', 'status',
        'shipping_address', 'contact_info', 'notes',
        'payment_screenshot', 'payment_transaction_id', 'payment_status'
    ];

    protected $casts = [
        'items' => 'array',
        'shipping_address' => 'array',
        'contact_info' => 'array',
    ];
}

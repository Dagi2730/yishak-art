<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonolithicRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_name',
        'user_email',
        'contact_method',
        'contact_value',
        'artwork_title',
        'size',
        'quantity',
        'notes'
    ];
}

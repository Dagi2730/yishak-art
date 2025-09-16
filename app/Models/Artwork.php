<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'subcategory',
        'base_price',
        'min_price',
        'status',
        'images',
        'sizes',
        'is_featured',
    ];

    protected $casts = [
        'images' => 'array',
        'sizes' => 'array'
    ];

    public function getPriceRangeAttribute()
    {
        return [
            'min' => $this->min_price ?? $this->base_price,
            'max' => $this->base_price
        ];
    }
}

// app/Models/Faq.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $guarded = [];
}
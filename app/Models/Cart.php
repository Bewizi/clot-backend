<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'product_id',
        'name',
        'image',
        'price',
        'size',
        'color',
        'category',
        'quantity'
    ];

    protected function casts(): array
    {
        return [
            'price'=>'float',
            'quantity'=>'integer'
        ];
    }

    public function  user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

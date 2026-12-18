<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasUuids; use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'image',
        'gender',
        'description',
        'price',
        'status',
        'created_at',
        'updated_at'
    ];

    protected function casts():array
    {
        return [
          'price'=>'float'
        ];

    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

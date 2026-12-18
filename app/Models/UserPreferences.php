<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreferences extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'shopping_for',
        'age_range',
    ];

    protected $casts = [
        'shopping_for' => ShoppingFor::class,
        'age_range' => AgeRange::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

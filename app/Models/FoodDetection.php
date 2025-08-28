<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodDetection extends Model
{
    protected $fillable = [
        'user_id',
        'food_name',
        'image_path',
        'calories',
        'protein',
        'fat',
        'carbs',
        'fiber',
        'sugar',
        'sodium',
        'description',
        'full_response',
        'points_earned'
    ];

    protected $casts = [
        'full_response' => 'array',
        'calories' => 'decimal:2',
        'protein' => 'decimal:2',
        'fat' => 'decimal:2',
        'carbs' => 'decimal:2',
        'fiber' => 'decimal:2',
        'sugar' => 'decimal:2',
        'sodium' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

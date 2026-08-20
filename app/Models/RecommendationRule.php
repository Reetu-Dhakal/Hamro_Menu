<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class RecommendationRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'antecedent_items',
        'consequent_items',
        'support',
        'confidence',
        'lift',
        'order_count',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'antecedent_items' => 'array',
            'consequent_items' => 'array',
            'support' => 'decimal:4',
            'confidence' => 'decimal:4',
            'lift' => 'decimal:4',
            'order_count' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}

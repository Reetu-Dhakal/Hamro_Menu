<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'billing_period',
        'menu_item_limit',
        'table_limit',
        'staff_limit',
        'manager_limit',
        'storage_limit_mb',
        'is_active',
        'is_popular',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'menu_item_limit' => 'integer',
            'table_limit' => 'integer',
            'staff_limit' => 'integer',
            'manager_limit' => 'integer',
            'storage_limit_mb' => 'integer',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function features(): HasMany
    {
        return $this->hasMany(PlanFeature::class);
    }

    public function hasFeature(string $featureSlug): bool
    {
        return $this->features()
            ->whereHas('feature', fn ($q) => $q->where('slug', $featureSlug))
            ->where('is_enabled', true)
            ->exists();
    }

    public function getLimit(string $limitName): ?int
    {
        return $this->{$limitName} ?? null;
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}

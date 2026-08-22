<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Restaurant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'status',
        'name',
        'slug',
        'description',
        'cuisine',
        'address',
        'city',
        'state',
        'phone',
        'email',
        'website',
        'logo',
        'cover_image',
        'price_range',
        'rating',
        'total_reviews',
        'total_followers',
        'is_verified',
        'is_active',
        'is_featured',
        'opening_hours',
        'amenities',
        'payment_methods',
        'policies',
        'latitude',
        'longitude',
        'timezone',
        'business_registration_number',
        'tax_number',
        'business_certificate',
        'owner_photo',
        'restaurant_photos',
        'rejection_reason',
        'verified_at',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:1',
            'total_reviews' => 'integer',
            'total_followers' => 'integer',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'opening_hours' => 'array',
            'amenities' => 'array',
            'payment_methods' => 'array',
            'policies' => 'array',
            'restaurant_photos' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'verified_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isApproved(): bool
    {
        return $this->status === 'active';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'restaurant_users')
            ->withPivot('role', 'is_active')
            ->withTimestamps();
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(RestaurantTable::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(RestaurantPost::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latest();
    }

    public function plan(): HasOneThrough
    {
        return $this->hasOneThrough(Plan::class, Subscription::class, 'restaurant_id', 'id', null, 'plan_id')
            ->where('status', 'active');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'favorable_id')
            ->where('favorable_type', self::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class, 'mediable_id')
            ->where('mediable_type', self::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function recommendationRules(): HasMany
    {
        return $this->hasMany(RecommendationRule::class);
    }
}

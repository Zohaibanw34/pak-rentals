<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'sub_category_id',
        'title',
        'description',
        'price_per_day',
        'price_per_week',
        'price_per_month',
        'security_deposit',
        'location_city',
        'location_tehsil',
        'location_area',
        'lat',
        'lng',
        'images',
        'meta',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'meta' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(ListingAvailability::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function featuredListings(): HasMany
    {
        return $this->hasMany(FeaturedListing::class);
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_listings')
            ->withPivot('created_at');
    }

    /**
     * Scope: listings that are currently featured via the featured_listings table
     * (date-based, paid feature periods). Prefer this over the boolean is_featured flag.
     */
    public function scopeCurrentlyFeatured($query)
    {
        return $query->whereHas('featuredListings', function ($q) {
            $q->where('is_active', true)
              ->where('starts_at', '<=', now())
              ->where('ends_at', '>=', now());
        });
    }
}

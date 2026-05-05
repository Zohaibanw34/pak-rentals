<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'listing_id',
        'renter_id',
        'host_id',
        'start_date',
        'end_date',
        'listing_amount',
        'commission_amount',
        'delivery_fee',
        'total_amount',
        'status',
        'payment_status',
        'host_note',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function renter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renter_id');
    }

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function handoverProofs(): HasMany
    {
        return $this->hasMany(HandoverProof::class);
    }

    public function pickupProofs(): HasMany
    {
        return $this->hasMany(HandoverProof::class)->where('type', 'pickup');
    }

    public function returnProofs(): HasMany
    {
        return $this->hasMany(HandoverProof::class)->where('type', 'return');
    }
}

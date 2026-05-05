<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HandoverProof extends Model
{
    protected $fillable = [
        'booking_id',
        'uploaded_by',
        'type',
        'role',
        'photos',
        'note',
        'disputed',
        'dispute_note',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'disputed' => 'boolean',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Query scope: filter to a specific booking + type combination.
     * Use: HandoverProof::forBookingType($bookingId, 'pickup')->count()
     */
    public function scopeForBookingType($query, int $bookingId, string $type)
    {
        return $query->where('booking_id', $bookingId)->where('type', $type);
    }

    /**
     * True when both host AND renter have submitted proof for this type.
     *
     * @deprecated Use the scopeForBookingType scope or a dedicated service instead.
     */
    public static function bothSubmitted(int $bookingId, string $type): bool
    {
        return self::where('booking_id', $bookingId)
            ->where('type', $type)
            ->count() >= 2;
    }
}

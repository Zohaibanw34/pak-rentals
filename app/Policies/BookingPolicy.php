<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Booking $booking): bool
    {
        return $booking->renter_id === $user->id || $booking->host_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Booking $booking): bool
    {
        return $booking->host_id === $user->id || $booking->renter_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }

    public function restore(User $user, Booking $booking): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }

    public function forceDelete(User $user, Booking $booking): bool
    {
        return $user->hasRole('admin');
    }

    public function approve(User $user, Booking $booking): bool
    {
        return $booking->host_id === $user->id;
    }

    public function reject(User $user, Booking $booking): bool
    {
        return $booking->host_id === $user->id;
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $booking->renter_id === $user->id;
    }

    public function complete(User $user, Booking $booking): bool
    {
        return $booking->host_id === $user->id;
    }

    public function handover(User $user, Booking $booking): bool
    {
        return ($booking->host_id === $user->id || $booking->renter_id === $user->id)
            && $booking->status === 'active';
    }
}

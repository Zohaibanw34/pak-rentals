<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Listing $listing): bool
    {
        return $listing->status === 'approved' || $listing->user_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function restore(User $user, Listing $listing): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }

    public function forceDelete(User $user, Listing $listing): bool
    {
        return $user->hasRole('admin');
    }

    public function manageAvailability(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id;
    }

    public function moderate(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }
}

<?php

namespace App\Policies;

use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Report $report): bool
    {
        return $report->reporter_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Report $report): bool
    {
        return $report->reporter_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function delete(User $user, Report $report): bool
    {
        return $report->reporter_id === $user->id || $user->hasAnyRole(['admin', 'moderator']);
    }

    public function restore(User $user, Report $report): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }

    public function forceDelete(User $user, Report $report): bool
    {
        return $user->hasRole('admin');
    }

    public function moderate(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'moderator']);
    }
}

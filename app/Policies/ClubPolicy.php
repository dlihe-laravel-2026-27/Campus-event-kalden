<?php

namespace App\Policies;

use App\Models\Club;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ClubPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Club $club): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Club $club): bool
    {
        return $user->isAdmin();
    }
}

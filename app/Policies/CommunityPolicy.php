<?php

namespace App\Policies;

use App\Models\Community;
use App\Models\User;

class CommunityPolicy
{
    public function view(User $user, Community $community): bool
    {
        // Allow if user is owner, admin or member of the community
        return $user->id === $community->owner_id ||
               $community->members->contains($user->id);
    }

    public function update(User $user, Community $community): bool
    {
        return $user->id === $community->owner_id || $community->admins->contains($user->id);
    }

    public function delete(User $user, Community $community): bool
    {
        return $user->id === $community->owner_id;
    }

    public function manageMembers(User $user, Community $community): bool
    {
        return $user->id === $community->owner_id || $community->admins->contains($user->id);
    }
}

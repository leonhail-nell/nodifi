<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Group;
use App\User;

class GroupPolicy
{
    public function view(User $user, Group $group): bool
    {
        return filled(
            Group::query()
                ->accessible($user)
                ->where('id', $group->id)
                ->exists()
        );
    }
}

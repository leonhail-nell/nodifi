<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Group;
use App\User;

class GroupPolicy
{
    public function view(User $user, Group $group): bool
    {
        return Group::query()
            ->accessible($user)
            ->where('id', $group->id)
            ->exists();
    }

    public function create(User $user, Group $group): bool
    {
        return false;
    }

    public function update(User $user, Group $group): bool
    {
        return $this->view($user, $group);
    }

    public function delete(User $user, Group $group): bool
    {
        return true;
    }
}

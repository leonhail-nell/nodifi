<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Models\Application\Group;

class GroupObserver
{
    public function creating(Group $group): void
    {
        if (blank($group->slug)) {
            $group->slug = $group->id;
        }
    }
}

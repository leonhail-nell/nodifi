<?php

declare(strict_types=1);

namespace App\Observers\Application;

use App\Lenders\Actions\CreateOnPanelLendersForGroup;
use App\Models\Application\Group;
use Illuminate\Support\Str;

class GroupObserver
{
    public function creating(Group $group): void
    {
        if (blank($group->slug)) {
            $group->slug = Str::of($group->name)->slug()->before('-pty')->before('-atf')->toString();
        }
    }

    public function created(Group $group): void
    {
        app(CreateOnPanelLendersForGroup::class)->__invoke((string) $group->id);
    }
}

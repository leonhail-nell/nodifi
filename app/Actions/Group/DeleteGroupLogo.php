<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;

class DeleteGroupLogo
{
    public function __invoke(Group $group): bool
    {
        if (is_null($group->settings->theme->logoPath)) {
            return true;
        }

        return tap(
            Storage::delete($group->settings->theme->logoPath),
            function () use ($group) {
                $group->settings->theme->logoPath = null;
                $group->save();
            }
        );
    }
}

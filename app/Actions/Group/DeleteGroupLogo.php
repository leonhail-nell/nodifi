<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;

class DeleteGroupLogo
{
    public function __invoke(Group $group)
    {
        if (! is_null($group->settings->theme->logoPath)) {
            Storage::delete($group->settings->theme->logoPath);
        }

        $group->settings->theme->logoPath = null;

        $group->save();
    }
}

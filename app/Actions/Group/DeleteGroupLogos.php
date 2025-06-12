<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;

class DeleteGroupLogos
{
    public function __invoke(Group $group): bool
    {
        if ($group->settings->theme->largeLightLogo) {
            Storage::delete($group->settings->theme->largeLightLogo);
            $group->settings->theme->largeLightLogo = null;
        }

        if ($group->settings->theme->largeDarkLogo) {
            Storage::delete($group->settings->theme->largeDarkLogo);
            $group->settings->theme->largeDarkLogo = null;
        }

        if ($group->settings->theme->smallLightLogo) {
            Storage::delete($group->settings->theme->smallLightLogo);
            $group->settings->theme->smallLightLogo = null;
        }

        return $group->save();
    }
}

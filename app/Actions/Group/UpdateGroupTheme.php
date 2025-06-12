<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Enums\BrandLogoPreference;
use App\Models\Application\Group;

class UpdateGroupTheme
{
    public function __invoke(
        Group $group,
        ?string $primaryColour,
        ?string $secondaryColour,
        ?string $tertiaryColour,
        ?string $sidebarColour,
        ?string $sidebarTextColour,
        ?string $sidebarContrastColour,
        ?BrandLogoPreference $sidebarLogoPreference,
    ): bool {
        $group->settings->theme->primaryColour = $primaryColour;
        $group->settings->theme->secondaryColour = $secondaryColour;
        $group->settings->theme->tertiaryColour = $tertiaryColour;
        $group->settings->theme->sidebarColour = $sidebarColour;
        $group->settings->theme->sidebarTextColour = $sidebarTextColour;
        $group->settings->theme->sidebarContrastColour = $sidebarContrastColour;
        $group->settings->theme->sidebarLogoPreference = $sidebarLogoPreference?->value;

        return $group->save();
    }
}

<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Http\Requests\Pages\Settings\UpdateGroupThemeRequest;
use App\Models\Application\Group;

class UpdateGroupTheme
{
    public function __invoke(UpdateGroupThemeRequest $request, Group $group)
    {
        $group->settings->theme->primaryColour = $request->primary_colour;
        $group->settings->theme->secondaryColour = $request->secondary_colour;
        $group->settings->theme->tertiaryColour = $request->tertiary_colour;
        $group->settings->theme->sidebarColour = $request->sidebar_colour;
        $group->settings->theme->sidebarTextColour = $request->sidebar_text_colour;

        $group->save();
    }
}

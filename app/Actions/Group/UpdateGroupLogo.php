<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\Http\Requests\Pages\Settings\UpdateGroupLogoRequest;
use App\Models\Application\Group;

class UpdateGroupLogo
{
    public function __construct(private DeleteGroupLogo $deleteGroupLogo)
    {
    }

    public function __invoke(UpdateGroupLogoRequest $request, Group $group)
    {
        if (! is_null($group->settings?->theme->logoPath)) {
            $this->deleteGroupLogo->__invoke($group);
        }

        $path = $request->file('logo')
            ->storePublicly("groups/{$group->slug}/logos");

        $group->settings->theme->logoPath = $path;

        $group->save();
    }
}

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

    public function __invoke(UpdateGroupLogoRequest $request, Group $group): string|false
    {
        if (! is_null($group->settings?->theme->logoPath)) {
            $this->deleteGroupLogo->__invoke($group);
        }

        if ($result = $this->storeLogo($request, $group)) {
            $group->settings->theme->logoPath = $result;
            $group->save();
        }

        return $result;
    }

    protected function storeLogo(UpdateGroupLogoRequest $request, Group $group): string|false
    {
        return $request->file('logo')->storePublicly("groups/{$group->slug}/logos");
    }
}

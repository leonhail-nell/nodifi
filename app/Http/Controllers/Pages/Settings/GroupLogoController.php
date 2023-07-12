<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Group\DeleteGroupLogo;
use App\Actions\Group\UpdateGroupLogo;
use App\Enums\NotificationType;
use App\Http\Requests\Pages\Settings\UpdateGroupLogoRequest;
use App\Models\Application\Group;

class GroupLogoController
{
    public function store(UpdateGroupLogoRequest $request, Group $group, UpdateGroupLogo $updateGroupLogo)
    {
        $updateGroupLogo($request, $group);

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated'
        );
    }

    public function delete(Group $group, DeleteGroupLogo $deleteGroupLogo)
    {
        $deleteGroupLogo($group);

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated'
        );
    }
}

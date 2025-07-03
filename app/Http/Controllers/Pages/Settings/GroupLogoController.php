<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\AccountSettings\Group\Enum\BrandImageType;
use App\Actions\Group\DeleteGroupImage;
use App\Actions\Group\UpdateGroupLogo;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Settings\UpdateGroupLogoRequest;
use App\Models\Application\Group;

class GroupLogoController extends Controller
{
    public function store(UpdateGroupLogoRequest $request, Group $group, UpdateGroupLogo $updateGroupLogo)
    {
        $this->authorize('update', $group);

        $result = $updateGroupLogo($request->file('logo'), $group);

        if (! $result) {
            return back()->withNotification(
                NotificationType::Error,
                'Group Settings Failed To Update',
                'Something went wrong, please try again.'
            );
        }

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated'
        );
    }

    public function delete(Group $group, DeleteGroupImage $deleteGroupImage)
    {
        $this->authorize('update', $group);

        $result = $deleteGroupImage($group, BrandImageType::Crm);

        if (! $result) {
            return back()->withNotification(
                NotificationType::Error,
                'Group Settings Failed To Update',
                'Something went wrong, please try again.'
            );
        }

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated'
        );
    }
}

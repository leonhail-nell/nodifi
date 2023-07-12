<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Group\UpdateTopSixLenders;
use App\Enums\NotificationType;
use App\Http\Requests\Pages\Settings\UpdateGroupTopSixLendersRequest;
use App\Models\Application\Group;

class GroupTopSixLendersController
{
    public function __invoke(
        UpdateGroupTopSixLendersRequest $request,
        Group $group,
        UpdateTopSixLenders $updateTopSixLenders
    ) {
        $updateTopSixLenders($request, $group);

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated'
        );
    }
}

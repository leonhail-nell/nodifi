<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Actions\Group\UpdateGroupWidget;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Settings\UpdateGroupWidgetRequest;
use App\Models\Application\Group;

class GroupWidgetController extends Controller
{
    public function update(
        UpdateGroupWidgetRequest $request,
        Group $group,
        UpdateGroupWidget $updateGroupWidget,
    ) {
        $this->authorize('update', $group);

        $updateGroupWidget($request, $group);

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated'
        );
    }
}

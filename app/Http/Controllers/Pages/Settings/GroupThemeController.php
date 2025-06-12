<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Settings\UpdateGroupThemeRequest;
use App\Models\Application\Group;

class GroupThemeController extends Controller
{
    public function update(UpdateGroupThemeRequest $request, Group $group)
    {
        $this->authorize('update', $group);

        return back()->withNotification(
            NotificationType::Success,
            'Group Settings Updated',
            'The group settings were successfully updated. Refresh the page for changes to take effect.'
        );
    }
}

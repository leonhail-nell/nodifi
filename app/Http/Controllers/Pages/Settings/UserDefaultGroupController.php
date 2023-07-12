<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Settings;

use App\Enums\NotificationType;
use App\Http\Requests\Pages\Settings\UpdateUserDefaultGroupRequest;

class UserDefaultGroupController
{
    public function __invoke(UpdateUserDefaultGroupRequest $request)
    {
        $request->user()->defaultGroup()->associate($request->integer('default_group_id'))->save();

        if ($request->boolean('redirect') === true) {
            return back()->withNotification(
                NotificationType::Success,
                'User Settings Updated',
                'The user default group was successfully updated'
            );
        }
    }
}

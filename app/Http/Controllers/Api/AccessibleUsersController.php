<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Users\GetAccessibleUsers;
use Illuminate\Http\Request;

class AccessibleUsersController
{
    public function __invoke(
        Request $request,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return $getAccessibleUsers(
            $request->user(),
            $request->string('filter')->toString(),
            $request->has('groupId') ? (int) $request->groupId : null
        );
    }
}

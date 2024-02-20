<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Group\GetAccessibleGroups;
use Illuminate\Http\Request;

class AccessibleGroupsController
{
    public function __invoke(
        Request $request,
        GetAccessibleGroups $getAccessibleGroups,
    ) {
        return $getAccessibleGroups(
            $request->user(),
            $request->integer('user'),
            $request->string('filter')->toString()
        );
    }
}

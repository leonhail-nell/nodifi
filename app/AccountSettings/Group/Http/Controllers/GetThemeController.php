<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Exceptions\UserException;
use App\User;
use Illuminate\Http\Request;

class GetThemeController
{
    public function __invoke(Request $request): GroupThemeData
    {
        /** @var User $user */
        $user = $request->user();

        throw_if(
            is_null($defaultGroup = $user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        return GroupThemeData::fromGroup($defaultGroup);
    }
}

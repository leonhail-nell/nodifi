<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Http\Requests\UpdateTopSixLendersRequest;
use App\Exceptions\UserException;
use App\User;

class UpdateTopSixLendersController
{
    public function __invoke(
        UpdateTopSixLendersRequest $request,
    ) {
        /** @var User $user */
        $user = $request->user();

        throw_unless(
            filled($defaultGroup = $user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $defaultGroup->settings->lenders->topSix = $request->collect()->values()->toArray();
        $defaultGroup->save();

        return response()->noContent();
    }
}

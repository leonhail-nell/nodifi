<?php

// BOOP

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Http\Requests\UpdateTopSixLendersRequest;
use App\Exceptions\UserException;
use App\Models\Application\Group;

class UpdateTopSixLendersController
{
    public function __invoke(
        UpdateTopSixLendersRequest $request,
    ) {
        /** @var \App\User $user */
        $user = $request->user();

        throw_unless(
            filled($defaultGroup = $user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $this->updateGroupTopSix(
            $defaultGroup,
            $request->collect()->values()->toArray()
        );

        return response()->noContent();
    }

    /**
     * @param  array<string>  $lenderNames
     */
    private function updateGroupTopSix(Group $group, array $lenderNames): void
    {
        $group->settings->lenders->topSix = $lenderNames;
        $group->save();
    }
}

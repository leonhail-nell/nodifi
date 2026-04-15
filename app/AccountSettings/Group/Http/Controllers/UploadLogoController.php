<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Http\Requests\UploadLogoRequest;
use App\Actions\Group\UpdateGroupLogo;
use App\Exceptions\UserException;
use App\User;

class UploadLogoController
{
    public function __invoke(
        UploadLogoRequest $request,
        UpdateGroupLogo $updateGroupLogo,
    ) {
        /** @var User $user */
        $user = $request->user();

        throw_unless(
            filled($defaultGroup = $user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $updateGroupLogo->__invoke($request->validated('groupLogo'), $defaultGroup);

        return response()->noContent();
    }
}

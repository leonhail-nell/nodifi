<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Enum\BrandLogoType;
use App\Actions\Group\DeleteGroupLogo;
use App\Exceptions\UserException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DeleteLogoController
{
    public function __invoke(
        Request $request,
        BrandLogoType $type,
        DeleteGroupLogo $deleteGroupLogo,
    ) {
        /** @var \App\User $user */
        $user = $request->user();

        Gate::authorize('update', $defaultGroup = $user->defaultGroup);

        throw_unless(
            filled($defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $deleteGroupLogo->__invoke($defaultGroup, $type);

        return response()->noContent();
    }
}

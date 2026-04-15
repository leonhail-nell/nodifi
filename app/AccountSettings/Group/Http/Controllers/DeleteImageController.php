<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Enum\BrandImageType;
use App\Actions\Group\DeleteGroupImage;
use App\Exceptions\UserException;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DeleteImageController
{
    public function __invoke(
        Request $request,
        BrandImageType $type,
        DeleteGroupImage $deleteGroupImage,
    ) {
        /** @var User $user */
        $user = $request->user();

        Gate::authorize('update', $defaultGroup = $user->defaultGroup);

        throw_unless(
            filled($defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        $deleteGroupImage->__invoke($defaultGroup, $type);

        return response()->noContent();
    }
}

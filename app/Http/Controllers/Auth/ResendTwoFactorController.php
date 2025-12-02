<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\TwoFactorHandlers\ResolveTwoFactorHandlerForUser;
use App\Http\Controllers\Auth\Request\TwoFactorLoginRequest;

class ResendTwoFactorController
{
    public function __invoke(
        TwoFactorLoginRequest $request,
        ResolveTwoFactorHandlerForUser $twoFactorHandler,
    ) {
        $twoFactorHandler
            ->__invoke($request->challengedUser())
            ->prepare($request->challengedUser());

        return response()->noContent();
    }
}

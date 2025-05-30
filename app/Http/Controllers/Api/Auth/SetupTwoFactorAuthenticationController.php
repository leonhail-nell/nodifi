<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Fortify\Data\Responses\SetupTwoFactorAuthenticationData;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest;

final class SetupTwoFactorAuthenticationController
{
    public function __invoke(TwoFactorLoginRequest $request)
    {
        $user = $request->challengedUser();

        return $user->isTwoFactorConfirmed()
            ? []
            : SetupTwoFactorAuthenticationData::fromUser($user);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\Data\Responses\SetupTwoFactorAuthenticationData;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest;

class SetupTwoFactorAuthenticationController
{
    public function __invoke(TwoFactorLoginRequest $request)
    {
        $user = $request->challengedUser();

        if ($user->isTwoFactorConfirmed()) {
            return $request->wantsJson()
                ? []
                : response()->redirectTo(route('login'));
        }

        $data = SetupTwoFactorAuthenticationData::fromUser($user);

        return response()->json($data);
    }
}

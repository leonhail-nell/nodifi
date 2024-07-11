<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\ConfirmTwoFactor;
use Illuminate\Contracts\Auth\StatefulGuard;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest;
use Laravel\Fortify\Http\Responses\TwoFactorLoginResponse;

class ConfirmTwoFactorAndLogInController
{
    public function __invoke(
        TwoFactorLoginRequest $request,
        ConfirmTwoFactor $confirm,
        StatefulGuard $guard,
    ) {
        $confirm(
            $user = $request->challengedUser(),
            $request->input('code')
        );

        $guard->login($user, $request->remember());

        $request->session()->regenerate();

        return app(TwoFactorLoginResponse::class);
    }
}

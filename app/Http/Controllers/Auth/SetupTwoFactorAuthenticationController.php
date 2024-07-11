<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use Inertia\Inertia;
use Laravel\Fortify\Http\Requests\TwoFactorLoginRequest;

class SetupTwoFactorAuthenticationController
{
    public function __invoke(TwoFactorLoginRequest $request)
    {
        $user = $request->challengedUser();

        if ($user->isTwoFactorConfirmed()) {
            return response()->redirectTo(route('login'));
        }

        return Inertia::render('Auth/TwoFactorSetup', [
            'qrCode' => $user->twoFactorQrCodeSvg(),
            'recoveryCodes' => $user->recoveryCodes(),
        ]);
    }
}

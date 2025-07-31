<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\DisableTwoFactor;
use Illuminate\Http\Request;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorEnabledResponse;

class ResetTwoFactorAuthenticationController
{
    public function __construct(private EnableTwoFactorAuthentication $enableTwoFactorAuthentication) {}

    public function __invoke(Request $request, DisableTwoFactor $disableTwoFactor)
    {
        $disableTwoFactor($request->authenticatedUser());

        $this->enableTwoFactorAuthentication->__invoke($request->authenticatedUser());

        $request->session()->put([
            'login.id' => $request->authenticatedUser()->getKey(),
            'login.remember' => $request->boolean('remember'),
        ]);

        return app(TwoFactorEnabledResponse::class);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\DisableTwoFactor;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\TwoFactorDisabledResponse;

class DisableTwoFactorAuthenticationController
{
    public function __invoke(Request $request, DisableTwoFactor $disableTwoFactor)
    {
        $disableTwoFactor($request->user());

        return app(TwoFactorDisabledResponse::class);
    }
}

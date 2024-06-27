<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\ConfirmTwoFactor;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\TwoFactorConfirmedResponse;

class ConfirmTwoFactorAuthenticationController
{
    public function __invoke(Request $request, ConfirmTwoFactor $confirmTwoFactor)
    {
        $confirmTwoFactor($request->user(), $request->input('code'));

        return app(TwoFactorConfirmedResponse::class);
    }
}

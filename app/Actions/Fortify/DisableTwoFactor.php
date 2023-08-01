<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;

class DisableTwoFactor extends DisableTwoFactorAuthentication
{
    public function __invoke($user)
    {
        $user->update([
            'two_factor_confirmed' => false,
        ]);

        parent::__invoke($user);
    }
}

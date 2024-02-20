<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\User;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

class ConfirmTwoFactor
{
    public function __construct(
        private TwoFactorAuthenticationProvider $twoFactorAuthenticationProvider,
    ) {
    }

    public function __invoke(User $user, ?string $code)
    {
        throw_unless($code, ValidationException::withMessages(['code' => 'The provided two factor authentication code was invalid.']));
        throw_unless($this->twoFactorAuthenticationProvider->verify(decrypt($user->two_factor_secret), $code), ValidationException::withMessages(['code' => 'The provided two factor authentication code was invalid.']));

        $user->update([
            'two_factor_confirmed' => true,
        ]);
    }
}

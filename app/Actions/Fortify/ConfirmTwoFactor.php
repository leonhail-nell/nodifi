<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Actions\Fortify\TwoFactorHandlers\ResolveTwoFactorHandlerForUser;
use App\User;
use Illuminate\Validation\ValidationException;

class ConfirmTwoFactor
{
    public function __construct(
        private ResolveTwoFactorHandlerForUser $twoFactorHandler,
    ) {}

    public function __invoke(User $user, ?string $code)
    {
        throw_unless(
            filled($code),
            ValidationException::withMessages(['code' => 'The provided two factor authentication code was invalid.'])
        );

        throw_unless(
            $this->twoFactorHandler->__invoke($user)->verify($user, $code),
            ValidationException::withMessages(['code' => 'The provided two factor authentication code was invalid.'])
        );

        $user->update([
            'two_factor_confirmed' => true,
        ]);
    }
}

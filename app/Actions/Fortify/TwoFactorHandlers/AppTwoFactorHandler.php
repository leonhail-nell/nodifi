<?php

declare(strict_types=1);

namespace App\Actions\Fortify\TwoFactorHandlers;

use App\User;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

class AppTwoFactorHandler implements TwoFactorHandler
{
    public function __construct(
        private EnableTwoFactorAuthentication $enableTwoFactorAuthentication,
        private TwoFactorAuthenticationProvider $twoFactorAuthenticationProvider,
    ) {}

    public function prepare(User $user): void
    {
        if (! $user->isTwoFactorEnabled()) {
            $this->enableTwoFactorAuthentication->__invoke($user);
        }
    }

    public function verify(User $user, ?string $code): bool
    {
        return filled($code) && filled($user->two_factor_secret) && $this
            ->twoFactorAuthenticationProvider
            ->verify(decrypt($user->two_factor_secret), $code);
    }
}

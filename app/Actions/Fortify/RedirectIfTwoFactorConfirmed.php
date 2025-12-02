<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Actions\Fortify\TwoFactorHandlers\ResolveTwoFactorHandlerForUser;
use App\Auth\Concerns\ConfiguresTwoFactorAuthentication;
use App\Auth\Concerns\TwoFactorAuthenticatable;
use Illuminate\Contracts\Auth\StatefulGuard;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\LoginRateLimiter;

class RedirectIfTwoFactorConfirmed extends RedirectIfTwoFactorAuthenticatable
{
    use ConfiguresTwoFactorAuthentication;

    public function __construct(
        StatefulGuard $guard,
        LoginRateLimiter $limiter,
        private ResolveTwoFactorHandlerForUser $twoFactorHandler,
    ) {
        parent::__construct($guard, $limiter);
    }

    public function handle($request, $next)
    {
        $user = $this->validateCredentials($request);

        if ($user->isTwoFactorConfirmed() && in_array(TwoFactorAuthenticatable::class, class_uses_recursive($user))) {
            $this->twoFactorHandler->__invoke($user)->prepare($user);

            return $this->twoFactorChallengeResponse($request, $user);
        }

        return $next($request);
    }
}

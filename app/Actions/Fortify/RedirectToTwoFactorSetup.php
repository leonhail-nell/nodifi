<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Auth\Concerns\ConfiguresTwoFactorAuthentication;
use App\User;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\LoginRateLimiter;

class RedirectToTwoFactorSetup extends RedirectIfTwoFactorAuthenticatable
{
    use ConfiguresTwoFactorAuthentication;

    public function __construct(
        StatefulGuard $guard,
        LoginRateLimiter $limiter,
        private EnableTwoFactorAuthentication $enableTwoFactorAuthentication,
    ) {
        parent::__construct($guard, $limiter);
    }

    public function handle($request, $next)
    {
        $user = $this->validateCredentials($request);

        if ($this->enforcesTwoFactorForUser($user) && ! $user->isTwoFactorConfirmed()) {
            return $this->prepareTwoFactorSetupRequiredResponse($request, $user);
        }

        return $next($request);
    }

    private function prepareTwoFactorSetupRequiredResponse(
        Request $request,
        User $user,
    ): Response|RedirectResponse|JsonResponse {
        if (! $user->isTwoFactorEnabled()) {
            $this->enableTwoFactorAuthentication->__invoke($user);
        }

        $request->session()->put([
            'login.id' => $user->getKey(),
            'login.remember' => $request->boolean('remember'),
        ]);

        return $request->wantsJson()
            ? response()->json(['two_factor_setup' => true])
            : redirect()->route('two-factor.setup');
    }
}

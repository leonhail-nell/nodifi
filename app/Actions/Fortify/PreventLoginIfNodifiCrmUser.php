<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Auth\Concerns\ConfiguresTwoFactorAuthentication;
use App\User;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

class PreventLoginIfNodifiCrmUser extends RedirectIfTwoFactorAuthenticatable
{
    use ConfiguresTwoFactorAuthentication;

    public function handle($request, $next)
    {
        /** @var User $user */
        $user = $this->validateCredentials($request);

        if ($user->isCustomerPortalUser()) {
            return $next($request);
        }

        throw_if(
            $this->shouldLogInWithNodifiCrm($user),
            ValidationException::withMessages([
                Fortify::username() => [__('auth.nodificrm_login_required')],
            ])
        );

        return $next($request);
    }
}

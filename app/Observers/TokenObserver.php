<?php

declare(strict_types=1);

namespace App\Observers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Passport\Token;

class TokenObserver
{
    public function __construct(
        private Request $request,
        private TwoFactorAuthenticationProvider $provider,
    ) {
    }

    public function created(Token $token)
    {
        throw_if(
            $this->has2FA($token->user) && ! $this->hasCode(),
            ValidationException::withMessages([
                'code' => 'Two factor authentication code is required.',
            ])
        );

        throw_if(
            $this->has2FA($token->user) && $this->hasCode() && ! $this->codePasses($token->user),
            ValidationException::withMessages([
                'code' => 'Two factor authentication code is invalid.',
            ]),
        );

        // Noop if two factor check passes.
    }

    private function has2FA(?User $user): bool
    {
        return
            filled(optional($user)->two_factor_secret)
            && optional($user)->two_factor_confirmed
            && in_array(TwoFactorAuthenticatable::class, class_uses_recursive($user));
    }

    private function hasCode(): bool
    {
        return $this->request->has('code');
    }

    private function codePasses(User $user): bool
    {
        return $this->provider->verify(
            decrypt($user->two_factor_secret),
            $this->request->input('code')
        );
    }
}

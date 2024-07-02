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
            $this->has2FA($token) && ! $this->hasCode(),
            ValidationException::withMessages([
                'code' => 'Two factor authentication code is required.',
            ])
        );

        throw_if(
            $this->has2FA($token) && $this->hasCode() && ! $this->codePasses($token->user),
            ValidationException::withMessages([
                'code' => 'Two factor authentication code is invalid.',
            ]),
        );

        // Noop if two factor check passes.
    }

    private function has2FA(Token $token): bool
    {
        return
            $this->request->input('grant_type') === 'password'
            && $token->client?->password_client
            && filled(optional($token->user)->two_factor_secret)
            && optional($token->user)->two_factor_confirmed
            && in_array(TwoFactorAuthenticatable::class, class_uses_recursive($token->user));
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

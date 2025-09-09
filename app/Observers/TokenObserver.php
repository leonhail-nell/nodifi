<?php

declare(strict_types=1);

namespace App\Observers;

use App\Actions\Fortify\ConfirmTwoFactor;
use App\Auth\Concerns\ConfiguresTwoFactorAuthentication;
use App\Models\Passport\Token;
use App\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\TwoFactorAuthenticatable;

class TokenObserver
{
    use ConfiguresTwoFactorAuthentication;

    public function __construct(
        private Request $request,
        private TwoFactorAuthenticationProvider $provider,
        private EnableTwoFactorAuthentication $enableTwoFactorAuthentication,
        private ConfirmTwoFactor $confirmTwoFactor,
    ) {}

    public function created(Token $token): void
    {
        throw_if(
            $this->requiresPlatformCheck($token) && $this->shouldLogInWithAfx($token->user) && $this->usesNodifiCloudClient($token),
            ValidationException::withMessages([
                static::TWO_FACTOR_USER_ERROR_FIELD => __('auth.afx_login_required'),
            ])
        );

        // There are situations where we do not want to block token creation,
        // such as when creating refresh tokens, or when using grant types
        // that are not "password".
        if (! $this->requiresTwoFactorCheck($token)) {
            return;
        }

        throw_if(
            $this->requiresPlatformCheck($token) && $this->shouldLogInWithMyCrm($token->user) && $this->usesNodifiCloudClient($token),
            ValidationException::withMessages([
                static::TWO_FACTOR_USER_ERROR_FIELD => __('auth.mycrm_login_required'),
            ])
        );

        if ($this->requiresTwoFactorConfirmation($token)) {
            $this->confirmTwoFactor->__invoke($token->user, $this->request->input('code'));

            return;
        }

        if ($this->requiresTwoFactorSetup($token)) {
            throw $this->prepareTwoFactorSetupRequiredException($token->user);
        }

        throw_if(
            $this->requiresTwoFactorCode($token),
            ValidationException::withMessages([
                static::TWO_FACTOR_ERROR_FIELD => __('auth.two_factor_code_required'),
            ])
        );

        throw_if(
            $this->isTwoFactorCodeInvalid($token),
            ValidationException::withMessages([
                static::TWO_FACTOR_ERROR_FIELD => __('auth.two_factor_code_invalid'),
            ]),
        );

        // Noop if two factor check passes.
    }

    public function requiresPlatformCheck(Token $token): bool
    {
        return (
            $this->request->input('grant_type') === 'password'
            || $this->request->input('grant_type') === 'refresh_token'
        )
            && $token->client?->password_client
            && $token->user;
    }

    private function prepareTwoFactorSetupRequiredException(User $user): HttpResponseException
    {
        if (! $user->isTwoFactorEnabled()) {
            $this->enableTwoFactorAuthentication->__invoke($user);
        }

        return new HttpResponseException(response(
            status: Response::HTTP_FORBIDDEN,
            content: json_encode([
                'message' => __('auth.two_factor_setup_required'),
                'svg' => $user->twoFactorQrCodeSvg(),
                'url' => $user->twoFactorQrCodeUrl(),
                'recovery_codes' => json_decode(decrypt(
                    $user->two_factor_recovery_codes
                ), true),
            ]))
        );
    }

    private function requiresTwoFactorCheck(Token $token): bool
    {
        return $this->request->input('grant_type') === 'password'
            && $token->client?->password_client;
    }

    private function twoFactorConfirmed(Token $token): bool
    {
        return filled($token->user?->two_factor_secret)
            && $token->user->two_factor_confirmed
            && in_array(TwoFactorAuthenticatable::class, class_uses_recursive($token->user));
    }

    private function requiresTwoFactorConfirmation(Token $token): bool
    {
        return (! $this->twoFactorConfirmed($token))
            && $this->requestHasCode();
    }

    private function requiresTwoFactorSetup(Token $token): bool
    {
        return $this->enforcesTwoFactorForToken($token)
            && ! $this->twoFactorConfirmed($token);
    }

    private function requiresTwoFactorCode(Token $token): bool
    {
        return $this->twoFactorConfirmed($token)
            && ! $this->requestHasCode();
    }

    private function isTwoFactorCodeInvalid(Token $token): bool
    {
        return ! is_null($token->user)
            && $this->twoFactorConfirmed($token)
            && $this->requestHasCode()
            && ! $this->codePasses($token->user);
    }

    private function requestHasCode(): bool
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

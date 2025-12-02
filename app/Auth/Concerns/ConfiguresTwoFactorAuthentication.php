<?php

declare(strict_types=1);

namespace App\Auth\Concerns;

use App\User;
use Laravel\Passport\Token;

trait ConfiguresTwoFactorAuthentication
{
    public const TWO_FACTOR_ERROR_FIELD = 'code';

    public const TWO_FACTOR_USER_ERROR_FIELD = 'user';

    protected const TWO_FACTOR_CLIENTS = [
        'nodifi-cloud',
    ];

    protected function shouldLogInWithMyCrm(?User $user): bool
    {
        return config('features.enforce_2fa.enabled')
            && $user?->defaultGroup?->usesMyCrm() ?: false;
    }

    protected function shouldLogInWithAfx(?User $user): bool
    {
        return config('features.enforce_2fa.enabled')
            && $user?->defaultGroup?->usesAfx() ?: false;
    }

    protected function shouldLogInWithNodifiCrm(User $user): bool
    {
        return config('features.enforce_2fa.enabled')
            && $user->defaultGroup?->usesNodifiCrm() ?: false;
    }

    protected function enforcesTwoFactorForUser(User $user): bool
    {
        return config('features.enforce_2fa.enabled')
            && ($user->isB2b() || $user->isCustomerPortalUser());
    }

    protected function enforcesTwoFactorForToken(Token $token): bool
    {
        $user = $token->user;

        return $user instanceof User
            && $this->enforcesTwoFactorForUser($user)
            && $this->usesNodifiCloudClient($token);
    }

    protected function usesNodifiCloudClient(Token $token): bool
    {
        return isset($token->client->name)
            && in_array($token->client->name, static::TWO_FACTOR_CLIENTS);
    }
}

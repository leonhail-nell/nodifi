<?php

namespace App\Http\Middleware\Concerns;

use Illuminate\Http\Request;
use Laravel\Passport\PersonalAccessTokenResult;
use Spatie\Url\Url;

trait HandlesTokenRedirects
{
    protected function canRedirectWithToken(Request $request): bool
    {
        return $request->input('type') === 'token'
            && filled($this->getRedirectUrl($request));
    }

    protected function getRedirectUrl(Request $request): ?string
    {
        return $request->validate([
            'redirect' => 'url',
        ])['redirect'] ?? null;
    }

    protected function buildRedirectUrl(Request $request, PersonalAccessTokenResult $token): string
    {
        return Url::fromString($this->getRedirectUrl($request))
            ->withQueryParameter('access_token', $token->accessToken)
            ->withQueryParameter('expires_at', $token->token->expires_at->timestamp)
            ->__toString();
    }
}

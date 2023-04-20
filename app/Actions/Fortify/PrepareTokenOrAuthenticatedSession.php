<?php

namespace App\Actions\Fortify;

use Inertia\Inertia;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;
use Laravel\Passport\PersonalAccessTokenResult;
use Spatie\Url\Url;

class PrepareTokenOrAuthenticatedSession extends PrepareAuthenticatedSession
{
    public function handle($request, $next)
    {
        if ($request->input('type') === 'token' && $redirect = $this->getRedirectUrl($request)) {
            return Inertia::location($this->buildRedirectUrl(
                $redirect,
                $request->user()->createToken(''),
            ));
        }

        return parent::handle($request, $next);
    }

    private function getRedirectUrl($request): string
    {
        return $request->validate([
            'redirect' => 'url',
        ])['redirect'];
    }

    private function buildRedirectUrl(string $url, PersonalAccessTokenResult $token): string
    {
        return Url::fromString($url)
            ->withQueryParameter('access_token', $token->accessToken)
            ->withQueryParameter('exires_at', $token->token->expires_at->timestamp)
            ->__toString();
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\User;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class ProviderLoginController
{
    /** @var string[] */
    protected $configuredProviders = [
        'okta',
    ];

    /**
     * Redirect the user to the Okta authentication page.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider(string $provider)
    {
        $this->ensureValidProvider($provider);

        $url = route('sso-callback', $provider);

        // TODO: Later on, when we want to support per-tenant providers, we will
        // want to store the encrypted client_id and client_secret against the
        // tenant database record such that we can swap this out on the fly.
        config(["services.{$provider}.redirect" => $url]);

        // Log::info('Redirect Okta URL ' . $url);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from Okta.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback(string $provider)
    {
        $this->ensureValidProvider($provider);

        // TODO: Likewise when supporting per-tenant providers we will need to swap
        // out the client_id and client_secret values in the provider config for
        // the encrypted values that we are storing against the tenant record.

        $user = Socialite::driver($provider)->user();

        Log::debug('SSO User ', [$user]);

        /** @var \App\USer $localUser */
        $localUser = User::firstWhere([
            'email' => $user->getEmail(),
            'active' => 1,
        ]);

        Log::info('Local Nodifi User ', [$localUser]);

        if (! $localUser) {
            Log::debug('User '.$user->email.' has no access in LMAF login page ');

            return redirect()->away(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']));
        }

        $token = $localUser->createToken("{$provider} authentication")->accessToken;

        return redirect()->away(getNodifiCloudUrl("/login/{$provider}/redirect", ['access_token' => $token]));
    }

    /**
     * Determine if the given provider is one that we have configured via Socialite.
     *
     * This is a simple in_array check, where we currently only support one provider (Okta).
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureValidProvider(string $provider): void
    {
        abort_unless(in_array($provider, $this->configuredProviders), 400, 'Unknown SSO provider.');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\MyCRMUserException;
use App\Http\Middleware\HandleEmbedding;
use App\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\AbstractUser;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ProviderLoginController
{
    public const string HAS_COMPLETED_OAUTH_FLAG = 'hasCompletedOAuth';

    /** @var string[] */
    protected $configuredProviders = [
        'okta',
        'salesforce',
    ];

    /**
     * Redirect the user to the Okta authentication page.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    public function redirectToProvider(string $provider): RedirectResponse
    {
        $this->ensureValidProvider($provider);

        $this->configureProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from Okta.
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    public function handleProviderCallback(string $provider): RedirectResponse
    {
        $this->ensureValidProvider($provider);

        $this->configureProvider($provider);

        if (! $localUser = $this->getLocalUser(Socialite::driver($provider)->user())) {
            return $this->loginFailed();
        }

        return $this->login($localUser, $provider);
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
        abort_unless(
            in_array($provider, $this->configuredProviders),
            500,
            'Unknown SSO provider.'
        );

        abort_if(
            blank(config("services.{$provider}")),
            500,
            'SSO provider not configured.'
        );
    }

    /**
     * Set the relevant provider configuration.
     *
     * TODO: Later on, when we want to support per-tenant providers, we will
     * want to store the encrypted client_id and client_secret against the
     * tenant database record such that we can swap this out on the fly.
     */
    private function configureProvider(string $provider)
    {
        $url = route('sso-callback', $provider);

        Log::info("Configured {$provider} redirect URL", [
            'url' => $url,
        ]);

        config([
            "services.{$provider}.redirect" => $url,
        ]);
    }

    /**
     * Locate the corresponding local platform user for the authenticating SSO user.
     */
    private function getLocalUser(AbstractUser $user): ?User
    {
        Log::debug('SSO User', [$user]);

        $localUser = User::firstWhere([
            'email' => $user->getEmail(),
            'active' => 1,
        ]);

        Log::info('Local platform user', [$localUser]);

        if (is_null($localUser)) {
            Log::info("User {$user->getEmail()} has no access to Nodifi.");
        }

        return $localUser;
    }

    /**
     * Create a new access token for the given user.
     */
    private function getAccessToken(User $localUser, string $provider): string
    {
        return $localUser->createToken("{$provider} authentication")->accessToken;
    }

    private function login(User $user, string $provider)
    {
        if (redirect()->getIntendedUrl()) {
            Auth::login($user);

            return redirect()
                ->intended()
                ->with(self::HAS_COMPLETED_OAUTH_FLAG, true);
        }

        return redirect()->away(
            getNodifiCloudUrl("/login/{$provider}/redirect", [
                'access_token' => $this->getAccessToken($user, $provider),
            ])
        );
    }

    private function loginFailed()
    {
        $intendedUrl = redirect()->getIntendedUrl();
        $isMyCRMEmbedded = filled($intendedUrl) && str_contains($intendedUrl, needle: HandleEmbedding::EMBED_KEY.'='.HandleEmbedding::MYCRM_EMBED_VALUE);

        return match (true) {
            $isMyCRMEmbedded => throw MyCRMUserException::userNotProvisioned(),
            filled($intendedUrl) => throw new HttpException(Response::HTTP_UNAUTHORIZED),
            default => redirect()->away(getNodifiCloudUrl('/error', ['type' => 'user_not_configured']))
        };
    }
}

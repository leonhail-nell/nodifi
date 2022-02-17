<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Api\Auth\AuthenticateController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class ProviderLoginController extends AuthenticateController
{
    use AuthenticatesUsers;

    protected string $username;
    protected string $password;

    /** @var string[] */
    protected $configuredProviders = [
        'okta',
    ];

    /**
     * Redirect the user to the Okta authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider(string $provider)
    {
        $this->ensureValidProvider($provider);

        $url = route('sso-callback', 'okta');

        config(["services.{$provider}.redirect" => $url]);

        // Log::info('Redirect Okta URL ' . $url);
        // Log::info('ENV Okta redirect ' . env('OKTA_REDIRECT_URI'));

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from Okta.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback(Request $request)
    {
        $user = Socialite::driver('okta')->user();

        Log::debug('Okta User ', [$user]);

        $localUser = User::where('email', $user->email)
            ->where('active', 1)
            ->first();

        Log::info('Loan Market Local User ', [$localUser]);

        if (! $localUser) {
            Log::debug('User '.$user->email.' has no access in LMAF login page ');

            // * Work around to throw an error in frontend. We will provide fake token

            return redirect(getNodifiCloudUrl().'/login/okta/redirect?access_token='.Str::random(20));
        }

        $this->username = $localUser->username;
        $this->password = Str::random(10);

        // Log::debug('Generate Random Password: ' . $this->password); // DO NOT LEAVE PASSWORDS IN THE LOG

        try {
            $request->request->add([
                'data' => [
                    'attributes' => [
                        'email' => $localUser->email,
                        'password' =>  $this->password,
                        'password-confirmation' =>  $this->password,
                    ],
                ],
            ]);

            // Log::debug('Request to Reset Password ' , array($request->all())); // DO NOT LEAVE PASSWORDS IN THE LOG

            $resetController = new ResetPasswordController;
            $resetResponse = $resetController->resetPassword($request);

            Log::debug('resetResponse ', [$resetResponse]);

            parent::__construct($this->username, $this->password);

            Log::debug('Access Token '.$this->access_token);

            // Auth::login($localUser);

            Log::debug('Local User attempt to Login : ', [$localUser]);
        } catch (\Throwable $e) {
            Log::error('Error. Unable to login. '.$e->getMessage(), [$localUser]);

            return redirect(getNodifiCloudUrl().'/login/okta/redirect?access_token='.Str::random(20));
        }

        return redirect(getNodifiCloudUrl().'/login/okta/redirect?access_token='.$this->access_token);

        // return redirect()->intended('/');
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

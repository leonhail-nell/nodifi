<?php

namespace App\Http\Controllers\Auth\Okta;

use App\Http\Controllers\Api\Auth\AuthenticateController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Controller;
use App\Http\Helpers\DataHelpers;
use App\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Artisan;
use Socialite;

class LoginOktaController extends AuthenticateController
{
    use AuthenticatesUsers;

    protected $username;
    protected $password;

    public function __construct()
    {
    }

    /**
     * Redirect the user to the Okta authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider()
    {

        //* set the env OKTA_REDIRECT_URI according to the tenant
        
        $url = getNodifiDataUrl() . '/login/okta/callback';

        config(['services.okta.redirect' => $url]);

        DataHelpers::changeEnvironmentVariable('OKTA_REDIRECT_URI', $url);

        Artisan::call('config:clear');

        // Log::info('Redirect Okta URL ' . $url);
        // Log::info('ENV Okta redirect ' . env('OKTA_REDIRECT_URI'));

        return Socialite::driver('okta')->redirect();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */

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
}

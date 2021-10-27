<?php

namespace App\Http\Controllers\Auth\Okta;

use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Socialite;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Http\Controllers\Api\Auth\AuthenticateController;

class LoginOktaController extends AuthenticateController
{

    use AuthenticatesUsers;

    protected $username, $password;

    public function __construct(){}

    /**
     * Redirect the user to the Okta authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider()
    {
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

        Log::debug('Okta User ' , array($user));

        $localUser = User::where('email', $user->email)
            ->where('active', 1)
            ->first();

        Log::debug('Loan Market Local User ', array($localUser));

        if (!$localUser) {

            Log::debug('User ' . $user->email . ' has no access in LMAF login page ');

            // * Work around to throw an error in frontend. We will provide fake token

            return redirect(getNodifiCloudUrl() . '/login/okta/redirect?access_token=' . Str::random(20));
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
                        'password-confirmation' =>  $this->password
                    ]
                ]
            ]);

            // Log::debug('Request to Reset Password ' , array($request->all())); // DO NOT LEAVE PASSWORDS IN THE LOG

            $resetController = new ResetPasswordController;
            $resetResponse = $resetController->resetPassword($request);

            Log::debug('resetResponse ', array($resetResponse));

            parent::__construct($this->username, $this->password);

            Log::debug('Access Token '. $this->access_token);
            
            // Auth::login($localUser);

            Log::debug('Local User attempt to Login : ' , array($localUser));

        } catch (\Throwable $e) {

            Log::error('Error. Unable to login. ' . $e->getMessage() , array($localUser));

            return redirect(getNodifiCloudUrl() . '/login/okta/redirect?access_token=' . Str::random(20));

        }

        return redirect(getNodifiCloudUrl(). '/login/okta/redirect?access_token='. $this->access_token);

        // return redirect()->intended('/');
    }

}

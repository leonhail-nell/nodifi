<?php

namespace App\Http\Controllers\Auth\Okta;

use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Socialite;
use Illuminate\Support\Facades\Log;

class LoginOktaController extends Controller
{

    use AuthenticatesUsers;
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

        Log::debug('Okta Local User ' , array($localUser));

        if (!$localUser) {

            Log::debug('Redirect the user to no access ' , array($localUser));

            // return redirect('/error-noaccess');
        }

        try {

            $resetToken = new ResetPasswordController;
            $token = $resetToken->generatePasswordResetToken($localUser->email);

            Log::debug('Loan Market User Token ', array($token));

            Auth::login($localUser);

            Log::debug('Local User attempt to Login : ' , array($localUser));

        } catch (\Throwable $e) {

            Log::error('Error. Unable to login. ' . $e->getMessage() , array($localUser));

            return redirect('/login-okta');

        }

        return redirect( getNodifiCloudUrl(). '/login/okta/redirect?access_token='. $token);

        // return redirect()->intended('/');
    }

}

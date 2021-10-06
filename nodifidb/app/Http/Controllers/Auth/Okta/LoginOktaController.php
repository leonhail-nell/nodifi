<?php

namespace App\Http\Controllers\Auth\Okta;

use App\User;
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
     * Obtain the user information from Okta.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback(\Illuminate\Http\Request $request)
    {
       
        $user = Socialite::driver('okta')->user();

        Log::debug('Okta User ' , array($user));

        $localUser = User::where('email', $user->email)
            ->where('active', 1)
            ->first();

        Log::debug('Okta Local User ' , array($localUser));

        // create a local user with the email and token from Okta
        if (!$localUser) {

            Log::debug('Redirect the user to no access ' , array($localUser));

            // return redirect('/error-noaccess');
        }

        try {

            // * Pass the value to $request
            $request->request->add([
                'username' => $localUser->username,
                'password' =>  $localUser->password,
            ]);

            $this->validateLogin($request);

            Log::debug('Local User attempt to Login : ' , array($request->all()));

            $this->attemptLogin($request);

        } catch (\Throwable $e) {

            Log::error('Error. Unable to login. ' . $e->getMessage() , array($request->all()));

            return redirect('/login-okta');

        }

        return redirect()->intended('/');
    }

}

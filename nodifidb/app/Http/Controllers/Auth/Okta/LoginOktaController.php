<?php

namespace App\Http\Controllers\Auth\Okta;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Socialite;
use Illuminate\Support\Facades\Log;

class LoginOktaController extends Controller
{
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

        Log::info('Okta User ' . array($user));

        $localUser = User::where('email', $user->email)
            ->where('active', 1)
            ->first();

        Log::info('Okta Local User ' . array($localUser));

        // create a local user with the email and token from Okta
        if (!$localUser) {

            Log::info('Went here ' . array($localUser));

            // return redirect('/error-noaccess');
        } else {

            Log::info('Success Tokem:  ' . array($localUser));
            // if the user already exists, just update the token:
            $localUser->token = $user->token;
            $localUser->save();
        }

        try {
            Auth::login($localUser);
        } catch (\Throwable $e) {
            return redirect('/login-okta');
        }

        return redirect()->intended('/');
        //return redirect('/home');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}

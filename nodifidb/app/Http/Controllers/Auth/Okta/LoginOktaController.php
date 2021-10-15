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

class LoginOktaController extends Controller
{

    use AuthenticatesUsers;

    protected $headers = [
        'Accept' => 'application/json',
    ];

    protected $username, $password;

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

        $this->username = $localUser->username;


        Log::debug('Okta Local User ' , array($localUser));

        if (!$localUser) {

            Log::debug('Redirect the user to no access ' , array($localUser));

            // return redirect('/error-noaccess');
        }

        try {

            $resetController = new ResetPasswordController;

            $this->password = Str::random(10);

            Log::info('Generate Random Password: ' . $this->password);

            $request->request->add([
                'email' => $localUser->email,
                'password' =>  $this->password
            ]);

            Log::info('Request to Reset Password ' , array($request->all()));

            $resetResponse = $resetController->resetPassword($request);

            Log::info('resetResponse ', array($resetResponse));

            $accessToken = $this->getAuthToken();

            Log::info('Access Token '. $accessToken);
            
            // Auth::login($localUser);

            Log::debug('Local User attempt to Login : ' , array($localUser));

        } catch (\Throwable $e) {

            Log::error('Error. Unable to login. ' . $e->getMessage() , array($localUser));

            return redirect('/login-okta');

        }

        return redirect( getNodifiCloudUrl(). '/login/okta/redirect?access_token='. $accessToken);

        // return redirect()->intended('/');
    }

    private function getAuthToken()
    {
        $client = new Client();
        $url    = getNodifiCloudUrl() . '/oauth/token';

        Log::info('getAuthToken ', array('username' => $this->username, 'password' => $this->password));

        $request = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => [
                'username'  => $this->username,
                'password'  => $this->password
            ]
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->access_token;
    }

}

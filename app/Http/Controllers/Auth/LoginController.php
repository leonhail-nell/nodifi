<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    private $defaultDb;

    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->defaultDb = config('database.default');
    }

    /**
     * * OVERWRITTEN.
     *
     * Handle a login request to the application.
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // apply custom rules for tenant user auth attempts

        if (! $this->isCentral($request)) {
            if (! $this->preAuthoriseTenantUser($request)) {
                return $this->sendFailedLoginResponse($request);
            }
        }

        // end custom rules

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        $this->setDefaultDb($request, false);

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        $this->setDefaultDb($request);

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * * OVERWRITTEN.
     *
     * Log the user out of the application.
     *
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $this->setDefaultDb($request, false);

        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $this->setDefaultDb($request);

        return $this->loggedOut($request) ?: redirect('/');
    }

    /**
     * The user has been authenticated.
     *
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        if ($this->isCentral($request)) {
            $this->redirectTo = 'admin';
        } else {
            /*
             * note:
             * * uncomment when roles are applied
             */
            // if ($user && $user->roles()->whereIn('id', ['1-1', '7-1'])->exists()) {
            $this->redirectTo = 'api/docs/v1';
            // }
        }
    }

    public function username()
    {
        return 'username';
    }

    private function setDefaultDb($request, $reset = true)
    {
        $db = (! $reset && $this->isCentral($request)) ? 'central' : $this->defaultDb;

        config(['database.default' => $db]);
    }

    private function isCentral($request)
    {
        return in_array($request->getHost(), config('tenancy.central_domains'));
    }

    private static function preAuthoriseTenantUser($request)
    {
        $preAuthorised = true;

        $user = User::where('username', $request['username'])->first();

        if (! $user) {
            // no user - deny

            $preAuthorised = false;
        } else {
            $userSetting = $user->userSetting()->first();

            if (! $userSetting) {
                // no user setting - deny

                $preAuthorised = false;
            } else {
                if ($userSetting['b2b'] != 1) {
                    // user is not b2b - deny

                    $preAuthorised = false;
                }
            }
        }

        return $preAuthorised;
    }

    protected function redirectTo()
    {
        if (in_array(request()->getHost(), config('tenancy.central_domains'))) {
            return '/admin';
        }

        return '/api/docs/v1';
    }
}

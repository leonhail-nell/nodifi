<?php

namespace App\Http\Controllers\Auth;

use App\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use SocialiteProviders\Manager\OAuth2\User as SocialiteUser;

class SalesForceController
{
    public function redirectToProvider()
    {
        return Socialite::driver('salesforce')->redirect();
    }

    public function handleProviderCallback()
    {
        $nodifiUser = $this->nodifiUser(
            Socialite::driver('salesforce')->user()
        );

        return Redirect::to(
            $this->redirectUrl($nodifiUser)
        );
    }

    protected function nodifiUser(SocialiteUser $user): ?User
    {
        return User::firstWhere([
            'email' => $user->email,
            'active' => true,
        ]);
    }

    protected function redirectUrl(User $user = null): string
    {
        return getNodifiCloudUrl().'/login/salesforce?'.http_build_query([
            'access_token' => $user ? $user->createToken('salesforce') : Str::random(20),
        ]);
    }
}

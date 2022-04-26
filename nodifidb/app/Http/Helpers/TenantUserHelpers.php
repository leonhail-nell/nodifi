<?php

namespace App\Http\Helpers;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TenantUserHelpers
{
    private $isAuthorized = false;
    public $domain = null;

    public function createUser($url, $params)
    {
        $client = new Client();
        $res = $client->request('POST', $url.'/user', [
            'headers'  => [
                'Authorization' => 'Bearer '.Config::get('dat.admin_passport_token'),
            ],
            'name'     => $params->username,
            'password' => $params->password,
            'email'    => $params->email,
        ]);

        return $res->getBody();
    }

    public function isAuthorized($email, $password)
    {
        $user = User::where('email', $email)->first();
        if ($user) {
            if (Hash::check($password, $user->password)) {
                $this->user = $user;
                $this->isAuthorized = true;
            }
        }

        return $this->isAuthorized;
    }

    public function getApiAuthorizationFields($url, $credentials)
    {
        $domain = $this->domain = $this->getDomainUrl($url);
        $oauthBag = $this->curlOAuth($domain, $credentials);

        return $oauthBag;
    }

    private function getDomainUrl($url)
    {
        $url_arr = explode('//', $url);
        $base_arr = explode('/', $url_arr[1]);

        return $url_arr[0].'//'.$base_arr[0];
    }

    private function curlOAuth($domain, $credentials)
    {
        $client = new Client();
        $res = $client->request('POST', $domain.'/oauth/token', [
            'headers'     => [
                'Accept'       => 'application/json',
                'Contant-Type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => [
                'client_id'     => $credentials->client_id,
                'client_secret' => $credentials->client_secret,
                'grant_type'    => 'password',
                'username'      => $credentials->username,
                'password'      => $credentials->password,
            ],
        ]);

        return $res->getBody()->getContents();
    }

    public function getApiUrls($token, $url)
    {
        $client = new Client();

        $res = $client->request('GET', $url.'/api/v1/urls', [
            'headers' => [
                'Accept'        => 'application/json',
                'Contant-Type'  => 'application/json',
                'Authorization' => 'Bearer '.$token,
            ],
            'query'   => [
                'domain' => $url,
            ],
        ]);

        return $res->getBody()->getContents();
    }

    public static function randomPassword($length = 16)
    {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()_+{}:<>?[];,.~`-=';
        $pass = []; //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < $length; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }

        return implode($pass); //turn the array into a string
    }

    public static function createUsername(?string $firstName = null, ?string $lastName = null): string
    {
        $nextId = Resources::getModel('users')->nextId();

        if (blank($firstName) || blank($lastName)) {
            return sprintf('%s.%d', Str::random(6), $nextId);
        }

        [$firstName, $lastName] = array_map(function ($name) {
            // Remove unwanted characters from names and convert to lowercase
            return strtolower(preg_replace('/[^a-z0-9\.]+/i', '', $name));
        }, func_get_args());

        return vsprintf('%s.%s.%s', [
            $firstName,
            $lastName,
            Resources::getModel('users')->nextId(),
        ]);
    }

    public static function generatePasswordResetToken(string $email): string
    {
        return tap(Str::random(255), function (string $token) use ($email): void {
            DB::table('password_resets')->updateOrInsert([
                'email' => $email,
            ], [
                'token' => Hash::make($token),
                'created_at' => Date::now(),
            ]);
        });
    }
}

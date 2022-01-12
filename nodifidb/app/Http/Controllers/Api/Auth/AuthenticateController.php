<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class AuthenticateController extends Controller
{
    protected $headers = [
        'Accept' => 'application/json',
    ];

    public $access_token;

    protected $username;
    protected $password;
    protected $api_url;
    protected $tenant;

    public function __construct()
    {
        $domain = tenant()->domains;
        $this->tenant = explode('.', array_pop($domain))[0];
        $this->api_url = config("dat.$this->tenant.dat_api_url");

        // Log::debug('AuthenticateController : ', array($this->username, $this->password, $this->tenant, $this->api_url));
        $this->access_token = $this->getAuthToken();
    }

    private function getAuthToken()
    {
        $client = new Client();
        $url = $this->api_url.'/oauth/token';
        $config = config("dat.$this->tenant");

        $request = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => [
                'client_secret'     =>  $config['dat_client_secret'],
                'username'          =>  ! isset($this->username) ? $config['dat_username'] : $this->username,
                'password'          =>  ! isset($this->password) ? $config['dat_password'] : $this->password,
                'client_id'         =>  $config['dat_client_id'],
                'grant_type'        =>  'password',
            ],
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->access_token;
    }
}

<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\App;

class AuthenticateController extends Controller
{
    public $access_token;

    protected $headers = [
        'Accept' => 'application/json',
    ];

    protected $username;

    protected $password;

    protected $api_url;

    protected ?string $tenant;

    public function __construct()
    {
        $this->tenant = getCurrentTenantSubDomain();
        $this->api_url = config("dat.{$this->tenant}.dat_api_url");
        $this->access_token = $this->getAuthToken();
    }

    private function getAuthToken()
    {
        $client = App::make(Client::class);
        $url = $this->api_url.'/oauth/token';
        $config = config("dat.{$this->tenant}");

        $request = $client->request('POST', $url, [
            'headers' => $this->headers,
            'form_params' => [
                'client_secret' => $config['dat_client_secret'],
                'username' => isset($this->username) ? $this->username : $config['dat_username'],
                'password' => isset($this->password) ? $this->password : $config['dat_password'],
                'client_id' => $config['dat_client_id'],
                'grant_type' => 'password',
            ],
        ]);

        $response = json_decode($request->getBody()->getContents());

        return $response->access_token;
    }
}

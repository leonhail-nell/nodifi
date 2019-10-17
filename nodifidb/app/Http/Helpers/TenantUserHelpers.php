<?php

namespace App\Http\Helpers;

use GuzzleHttp\Client;

class TenantUserHelpers
{

    public function createUser($url, $params)
    {
        $client = new Client();
        $res    = $client->request('POST', $url . '/user', [
            'headers'  => [
                'Authorization' => 'Bearer ' . env('ADMIN_PASSPORT_TOKEN')
            ],
            'name'     => $params->username,
            'password' => $params->password,
            'email'    => $params->email
        ]);

        return $res->getBody();
    }
}

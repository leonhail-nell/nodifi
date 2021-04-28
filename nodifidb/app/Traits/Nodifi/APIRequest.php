<?php

namespace App\Traits\Nodifi;

use GuzzleHttp\Client;

trait APIRequest
{
    public function get($url, $token)
    {
        $client = new Client();
        $url    = $this->nodifi_api_url . '/api/v1/' . $this->apiRouteNOD;

        $response = $client->request(
                    'GET',
                    $url,
                    [
                        'headers' =>
                        [
                            'Authorization' => "Bearer {$token}"
                        ]
                    ]
                )->getBody()->getContents();

        $response = json_decode($response, true);

        return $response;

    }
}

?>
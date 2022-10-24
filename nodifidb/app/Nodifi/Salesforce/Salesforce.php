<?php

namespace App\Nodifi\Salesforce;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class Salesforce
{
    public string $instanceUrl;
    public string $token;
    public Client $client;
    public array $request;

    public function __construct()
    {
        $this->client = App::make(Client::class);
       
        $this->auth();    
    }

    /**
     * Connect user into salesforce.
     *
     * @throws SalesforceException
     */
    public function auth(): void
    {   
        $assister = getDefaultAssister();
        $salesforce = Config::get('salesforce');
        $url = data_get($salesforce, "{$assister->value}.url");
        
        try {
            $request = $this->client->request('POST', $url . '/services/oauth2/token', [
                'headers'     => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'form_params' => [
                    'client_id'     => data_get($salesforce, 'client_id'),
                    'client_secret' => data_get($salesforce, 'client_secret'),
                    'username'      => data_get($salesforce, "{$assister->value}.username"),
                    'password'      => data_get($salesforce, "{$assister->value}.password"),
                    'grant_type'    => 'password',
                ],
            ]);
            $response = json_decode($request->getBody()->getContents(), true);

            $this->token = data_get($response, 'access_token');
            $this->instanceUrl = data_get($response, 'instance_url');
        } catch (Exception $e) {
            throw new SalesforceException(
                "Exception at Auth: {$e->getMessage()}\n\n{$e->getTraceAsString()}"
            );
        }
    }

    /**
     * Creates record into salesforce.
     */
    public function create(array $data, string $sfObject): object
    {
        $url = $this->instanceUrl.'/services/data/v55.0/sobjects/'.$sfObject;
        $this->setRequest($data);

        $request = $this->client->request('POST', $url, $this->request);

        return json_decode($request->getBody()->getContents());
    }

    /**
     * Updates record into salesforce.
     */
    public function update(array $data, string $sfObject): void
    {
        $url = $this->instanceUrl.'/services/data/v55.0/sobjects/'.$sfObject.'/'.data_get($data, 'Id');
        $this->setRequest(Arr::except($data, 'Id'));

        $this->client->request('PATCH', $url, $this->request);
    }

    /**
     * Fetch record to salesforce.
     */
    public function query(string $queryString): object
    {
        $url = $this->instanceUrl.'/services/data/v55.0/query?q='.$queryString;
        $this->setRequest();

        $request = $this->client->request('GET', $url, $this->request);

        return json_decode($request->getBody()->getContents());
    }

    protected function setRequest(array $data = []): void
    {
        $this->request = [
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer '.$this->token,
            ],
            'json' => $data,
        ];
    }
}

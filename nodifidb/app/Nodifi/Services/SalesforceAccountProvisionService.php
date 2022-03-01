<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\EmailController;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Nodifi\Service;
use App\Traits\EmailData;
use App\User;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Salesforce Account Provision Service.
 *
 * This service is setup specifically (and is strictly authoirsed) for loanmarket, plan, choice, fast tenants
 *
 * It will allow anyone with read-all-users permissions to provision partners (groups) and users in Salesforce via this auth protected Nodifi endpoint
 */
class SalesforceAccountProvisionService extends Service
{
    use EmailData;

    protected $name = 'salesforce-account-provision';

    protected $headers = [];

    const allowableTenants = ['plan', 'fast', 'choice', 'loanmarket'];

    protected function runService()
    {
        if (! $this->isAuthorised()) {
            abort(403, 'Forbidden Access');
        }

        $data = $this->data();
        $payload = ProxyHelpers::standardPayload($data['data']);

        Log::info('Salesforce Account Provision Service Payload : ', $payload);

        $this->setClassVars();

        $response = $this->callSfAPI($payload);

        $responseData = [];
        $responseData['data'] = DataHelpers::arrayKeysToCase((array) $response['data']['data'], 'kebab');

        $this->responseData = $responseData;
        $this->responseStatus = $response['status'];
    }

    private function isAuthorised()
    {
        $user = Auth::user();

        $domain = tenant()->domains;
        $this->tenant = explode('.', array_pop($domain))[0];

        if (! in_array($this->tenant, self::allowableTenants)) {
            return false;
        }

        if (! $user) {
            return false;
        }

        if (! $user->canRead('all', 'users')) {
            return false;
        }

        return true;
    }

    private function setClassVars()
    {
        $this->config = config('salesforce');

        $this->api_url = $this->config['api_url'];
        $this->path = $this->config['path'];
    }

    private function callSfAPI($payload)
    {
        $response = $this->getSfAuthTokenAndUrl();

        $instance_url = $response->instance_url;

        $response2 = $this->createSfPartnerAndUser($payload, $instance_url);

        return $response2;
    }

    private function getSfAuthTokenAndUrl()
    {
        $client = new Client();
        $url = $this->api_url.'/oauth2/token';

        $request = $client->request('POST', $url, [
            'headers'     => $this->headers,
            'form_params' => [
                'username'          =>  $this->config['username'],
                'password'          =>  $this->config['password'],
                'client_id'         =>  $this->config['client_id'],
                'client_secret'     =>  $this->config['client_secret'],
                'grant_type'        =>  'password',
            ],
        ]);

        $response = json_decode($request->getBody()->getContents());

        $this->headers = ['Authorization' => "Bearer $response->access_token"];

        return $response;
    }

    private function createSfPartnerAndUser($payload, $instance_url)
    {
        $client = new Client();

        try {
            $response = $client->request('POST', $instance_url.'/'.$this->path, [
                'headers' => array_merge($this->headers, ['Content-Type' => 'application/json']),
                'body'    => json_encode($payload),
            ]);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $response = $e->getResponse();
        }

        $data = json_decode($response->getBody()->getContents());

        if ($response->getStatusCode() === 200) {
            $data->userId = $this->getUserId($payload['user']['email']);
        }

        return [
            'data' => [
                'status'  => $response->getStatusCode().' '.$response->getReasonPhrase(),
                'data'    => $data,
            ],
            'status' => $response->getStatusCode(),
        ];
    }

    // get a user's id through email
    private function getUserId($email)
    {
        return User::where('email', $email)->first() ? User::where('email', $email)->first()->id : null;
    }

    // private function sendEmailToNewUser($userEmail) {
    //     $email = new EmailController((object) $this->getEmailData('welcomeUsers', $userEmail));
    //     $email->sendMail();

    //     Log::info('LISTEN sendUsersWelcomeEmail', [ 'sent to: '.$userEmail ]);
    // }
}

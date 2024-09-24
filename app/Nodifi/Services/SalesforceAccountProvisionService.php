<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Jobs\Salesforce\SendSubscriptionToLevin;
use App\MyCRM\Subscription\Actions\CreateOrUpdateGroupFromSubscription;
use App\MyCRM\Subscription\Actions\CreateOrUpdateUserFromSubscription;
use App\MyCRM\Subscription\Data\Subscription;
use App\Nodifi\Service;
use App\Traits\EmailData;
use App\User;
use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Salesforce Account Provision Service.
 *
 * This service is setup specifically (and is strictly authoirsed) for loanmarket, plan, choice, fast, byob tenants
 *
 * It will allow anyone with read-all-users permissions to provision partners (groups) and users in Salesforce via this auth protected Nodifi endpoint
 */
class SalesforceAccountProvisionService extends Service
{
    use EmailData;

    protected $api_url;

    protected $config;

    protected $headers = [];

    protected $name = 'salesforce-account-provision';

    protected $path;

    protected $tenant;

    private ClientInterface $client;

    protected function runService()
    {
        if (! $this->isAuthorised()) {
            abort(403, 'Forbidden Access');
        }

        $data = $this->data();
        $payload = ProxyHelpers::standardPayload($data['data']);

        Log::info('Salesforce Account Provision Service Payload : ', $payload);

        $this->setClassVars();

        // Send to Salesforce synchronously using legacy code.
        if (! config('features.provision_users_via_nodifi.enabled')) {
            $response = $this->callSfAPI($payload);

            DataHelpers::arrayKeysToCase((array) $response['data']['data'], 'kebab');

            $this->responseData[]['data'] = DataHelpers::arrayKeysToCase((array) $response['data']['data'], 'kebab');
            $this->responseStatus = $response['status'];

            return;
        }

        $message = 'Group created succesfully. User created succesfully';

        try {
            $subscription = Subscription::fromArray($payload);

            SendSubscriptionToLevin::dispatchForSubscription($subscription);

            DB::transaction(function () use ($subscription) {
                app(CreateOrUpdateGroupFromSubscription::class)->__invoke($subscription);
                app(CreateOrUpdateUserFromSubscription::class)->__invoke($subscription);
            });
        } catch (Exception $e) {
            $message = 'Failed to provision '.$e->getMessage();

            Log::error("Salesforce Account Provision Service Error : {$message}");
        } finally {
            $this->responseData[]['data'] = [
                'salesforce-user-id' => '',
                'salesforce-partner-id' => '',
                'message' => $message,
                'user-id' => '',
            ];

            $this->responseStatus = 200;
        }
    }

    private function isAuthorised()
    {
        $user = Auth::user();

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

        $this->client = app(Client::class);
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
        $url = $this->api_url.'/oauth2/token';

        $request = $this->client->request('POST', $url, [
            'headers' => $this->headers,
            'form_params' => [
                'username' => $this->config['username'],
                'password' => $this->config['password'],
                'client_id' => $this->config['client_id'],
                'client_secret' => $this->config['client_secret'],
                'grant_type' => 'password',
            ],
        ]);

        $response = json_decode($request->getBody()->getContents());

        $this->headers = ['Authorization' => "Bearer {$response->access_token}"];

        return $response;
    }

    private function createSfPartnerAndUser($payload, $instance_url)
    {
        try {
            $response = $this->client->request('POST', $instance_url.'/'.$this->path, [
                'headers' => array_merge($this->headers, ['Content-Type' => 'application/json']),
                'body' => json_encode($payload),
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
                'status' => $response->getStatusCode().' '.$response->getReasonPhrase(),
                'data' => $data,
            ],
            'status' => $response->getStatusCode(),
        ];
    }

    // get a user's id through email
    private function getUserId($email)
    {
        return User::where('email', $email)->first() ? User::where('email', $email)->first()->id : null;
    }
}

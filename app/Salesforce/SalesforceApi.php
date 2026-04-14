<?php

declare(strict_types=1);

namespace App\Salesforce;

use myoutdeskllc\SalesforcePhp\Connectors\SalesforceOAuthLoginConnector;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\SalesforceApi as BaseSalesforceApi;

/**
 * Wraps the vendor's SalesforceApi to override the login method with explicit
 * SalesforceOAuthLoginConnector so the login URL resolves to the absolute
 * token URL rather than being prefixed with the data-API's base path.
 *
 * The vendor's login() hardcodes a fresh SalesforceApiConnector, which
 * prevents us from swapping in our own subclass after login. We replicate the
 * flow here so:
 *   - the auth request is sent through the OAuth login connector (whose base URL is the plain instance host)
 *   - failed auth surfaces via `->throw()` instead of silently poisoning cached credentials with an empty instance URL
 *   - once auth succeeds, the API connector (our SalesforceConnector subclass) is installed on $this
 */
class SalesforceApi extends BaseSalesforceApi
{
    public function login(string $username, string $password, string $consumerKey, string $consumerSecret): string
    {
        $authConnector = new SalesforceOAuthLoginConnector();

        $loginRequest = new LoginApiUser();
        $loginRequest->body()->set([
            'grant_type' => 'password',
            'client_id' => $consumerKey,
            'client_secret' => $consumerSecret,
            'username' => $username,
            'password' => $password,
        ]);

        $response = $authConnector->send($loginRequest)->throw();

        $instanceUrl = $response->json('instance_url');
        $accessToken = $response->json('access_token');

        throw_if(
            condition: blank($instanceUrl) || blank($accessToken),
            exception: 'Salesforce login response missing instance_url or access_token.'
        );

        $this->setInstanceUrl($instanceUrl);
        $this->setConnector(new SalesforceConnector());
        $this->restoreAccessToken($accessToken);

        return $accessToken;
    }
}

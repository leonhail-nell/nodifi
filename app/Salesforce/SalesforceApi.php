<?php

declare(strict_types=1);

namespace App\Salesforce;

use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\SalesforceApi as BaseSalesforceApi;

/**
 * Wraps the vendor SalesforceApi to override login() with a connector that
 * opts in to base URL override (CVE-2026-33182).
 *
 * The vendor's login() hardcodes `new SalesforceApiConnector()`, which has
 * allowBaseUrlOverride = false. LoginApiUser::resolveEndpoint() returns a
 * fully-qualified URL, so Saloon v4 rejects it. Using SalesforceConnector
 * (which extends SalesforceApiConnector and sets allowBaseUrlOverride = true)
 * is safe because both the base URL and login endpoint are derived from
 * server-side config, not user input.
 */
class SalesforceApi extends BaseSalesforceApi
{
    public function login(string $username, string $password, string $consumerKey, string $consumerSecret): string
    {
        $connector = new SalesforceConnector();

        $loginRequest = new LoginApiUser();
        $loginRequest->body()->set([
            'grant_type' => 'password',
            'client_id' => $consumerKey,
            'client_secret' => $consumerSecret,
            'username' => $username,
            'password' => $password,
        ]);

        $response = $connector->send($loginRequest);

        $this->setConnector($connector);
        $this->setInstanceUrl($response->json('instance_url') ?? '');
        $this->restoreAccessToken($response->json('access_token') ?? '');

        return $response->json('access_token') ?? '';
    }
}

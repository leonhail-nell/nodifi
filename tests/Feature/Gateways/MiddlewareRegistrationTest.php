<?php

declare(strict_types=1);

use App\Gateways\MockGatewayServiceProvider;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Config;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

beforeEach(function () {
    Config::clearGlobalMiddleware();
});

afterEach(function () {
    Config::clearGlobalMiddleware();
});

it('service provider registers middleware', function () {
    config(['mock-gateways.integrations.salesforce.enabled' => true]);
    config(['mock-gateways.integrations.salesforce.log_requests' => true]);

    // Manually instantiate and boot the service provider
    $provider = new MockGatewayServiceProvider($this->app);
    $provider->boot();

    // Create a connector and request
    $connector = new SalesforceApiConnector();
    $request = new LoginApiUser();
    $request->body()->set([
        'grant_type' => 'password',
        'client_id' => 'test_client',
        'client_secret' => 'test_secret',
        'username' => 'test@success.com',
        'password' => 'password',
    ]);

    // Try to send the request - it should be intercepted by our middleware
    $response = $connector->send($request);

    // Check if it's our mock response
    expect($response->json())
        ->toHaveKey('access_token')
        ->access_token->toStartWith('MOCK_ACCESS_TOKEN_');
});

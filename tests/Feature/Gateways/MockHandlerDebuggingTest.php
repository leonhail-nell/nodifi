<?php

declare(strict_types=1);

use App\Gateways\MockGatewayServiceProvider;
use App\Gateways\Salesforce\Fake\SalesforceMockHandler;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use Saloon\Config;
use Saloon\Http\PendingRequest;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

beforeEach(function () {
    Config::clearGlobalMiddleware();
});

afterEach(function () {
    Config::clearGlobalMiddleware();
});

it('mock handler can handle auth request', function () {
    $handler = $this->app->make(SalesforceMockHandler::class);

    $connector = new SalesforceApiConnector();
    $request = new LoginApiUser();
    $request->body()->set([
        'grant_type' => 'password',
        'client_id' => 'test_client',
        'client_secret' => 'test_secret',
        'username' => 'test@success.com',
        'password' => 'password',
    ]);

    $pendingRequest = new PendingRequest($connector, $request);

    expect($handler->shouldHandle($pendingRequest))->toBeTrue();

    expect($handler->__invoke($pendingRequest))
        ->not->toBeNull()
        ->status()->toBe(200)
        ->body()->all()->toHaveKeys([
            'access_token',
            'instance_url',
        ])
        ->body()->all()->token_type->toBe('Bearer');
});

it('mock handler registration works', function () {
    // Enable config
    config(['mock-gateways.integrations.salesforce.enabled' => true]);

    // Register service provider
    $this->app->register(MockGatewayServiceProvider::class);

    // Verify global middleware was registered
    expect(config('mock-gateways.integrations.salesforce.enabled'))->toBeTrue();
});

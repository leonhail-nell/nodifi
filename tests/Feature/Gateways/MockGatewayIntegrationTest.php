<?php

declare(strict_types=1);

use App\Gateways\MockGatewayServiceProvider;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use Saloon\Config;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

beforeEach(function () {
    // Clear all global middleware first (including stray request prevention)
    Config::clearGlobalMiddleware();

    // Enable mock gateway for testing
    config(['mock-gateways.integrations.salesforce.enabled' => true]);
    config(['mock-gateways.integrations.salesforce.log_requests' => false]);

    // Manually instantiate and boot the service provider
    $provider = new MockGatewayServiceProvider($this->app);
    $provider->boot();
});

afterEach(function () {
    Config::clearGlobalMiddleware();
});

it('successful auth with test success credentials', function () {
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    $token = $salesforceApi->login(
        'test@success.com',
        'password',
        'mock_client_id',
        'mock_client_secret'
    );

    expect($token)->toStartWith('MOCK_ACCESS_TOKEN_');
});

it('query with multiple contacts pattern', function () {
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    // Login first
    $salesforceApi->login(
        'test@success.com',
        'password',
        'mock_client_id',
        'mock_client_secret'
    );

    expect($salesforceApi->executeQueryRaw(
        "SELECT Id, FirstName, LastName, Email FROM Contact WHERE FirstName LIKE '%Michael%'"
    ))
        ->totalSize->toBe(3)
        ->records->toHaveCount(3)
        ->done->toBeTrue()
        ->records->toHaveKeys([
            [
                'Id',
                'Email',
                'FirstName',
            ],
        ])
        ->records->{0}->toMatchArray([
            'Email' => 'michael.hansen@example.org',
            'FirstName' => 'Michael',
            'LastName' => 'Hansen',
        ])
        ->records->{1}->toMatchArray([
            'Email' => 'michael.ankunding@example.org',
            'FirstName' => 'Michael',
            'LastName' => 'Ankunding',
        ])
        ->records->{2}->toMatchArray([
            'Email' => 'michael.botsford@example.org',
            'FirstName' => 'Michael',
            'LastName' => 'Botsford',
        ]);
});

it('query with single contact pattern', function () {
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    // Login first
    $salesforceApi->login(
        'test@success.com',
        'password',
        'mock_client_id',
        'mock_client_secret'
    );

    expect($salesforceApi->executeQueryRaw(
        "SELECT Id, FirstName, LastName, Email FROM Contact WHERE Email LIKE '%Michael Dyrynda%'"
    ))
        ->totalSize->toBe(1)
        ->records->toHaveCount(1)
        ->done->toBeTrue()
        ->records->{0}->toMatchArray([
            'FirstName' => 'Michael',
            'LastName' => 'Dyrynda',
            'Email' => 'michael.dyrynda@example.com',
            'Phone' => '+17479087122',
            'MobilePhone' => '+12317482622',
            'MyCRMID__c' => 'MOCK_CRM_7087',
            'NodifiID__c' => 'MOCK_NODIFI_5631',
            'Owner' => [
                'NodifiUserId__c' => 'MOCK_USER_184',
            ],
        ]);
});

it('query with empty results pattern', function () {
    $salesforceApi = new SalesforceApi('https://test.salesforce.com', 'v51.0');

    // Login first
    $salesforceApi->login(
        'test@success.com',
        'password',
        'mock_client_id',
        'mock_client_secret'
    );

    expect($salesforceApi->executeQueryRaw(
        "SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%NonExistent%'"
    ))
        ->totalSize->toBe(0)
        ->records->toBeEmpty()
        ->done->toBeTrue();
});

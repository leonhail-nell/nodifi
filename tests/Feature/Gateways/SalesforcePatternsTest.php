<?php

declare(strict_types=1);

use App\Gateways\Salesforce\Fake\SalesforceMockHandler;
use App\Gateways\Salesforce\Fake\SalesforceResponseRegistry;
use Faker\Factory;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceApiConnector;
use myoutdeskllc\SalesforcePhp\Connectors\SalesforceOAuthLoginConnector;
use myoutdeskllc\SalesforcePhp\Requests\Auth\LoginApiUser;
use myoutdeskllc\SalesforcePhp\Requests\Query\ExecuteQuery;
use Saloon\Config;
use Saloon\Http\PendingRequest;
use Tests\TestCase;

uses(TestCase::class)->group('Salesforce');

beforeEach(function () {
    $faker = Factory::create();
    $faker->seed(12345);
    $this->registry = new SalesforceResponseRegistry($faker);
    $this->handler = new SalesforceMockHandler($this->registry);

    // Clear any existing global middleware
    Config::clearGlobalMiddleware();
});

it('contact single pattern matches correctly', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%Michael Dyrynda%'")
    );

    expect($this->handler->shouldHandle($pendingRequest))->toBeTrue();

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->and($response->data())
        ->totalSize->toBe(1)
        ->done->toBeTrue()
        ->records->toHaveCount(1);
});

it('contact multiple pattern matches correctly', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE FirstName LIKE '%Michael%'")
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->and($response->data())
        ->totalSize->toBe(3)
        ->done->toBeTrue()
        ->records->toHaveCount(3);
});

it('contact empty pattern matches correctly', function () {
    $connector = new SalesforceApiConnector();
    $request = new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%NonExistent%'");

    $pendingRequest = new PendingRequest($connector, $request);

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->and($response->data())
        ->totalSize->toBe(0)
        ->done->toBeTrue()
        ->records->toBeEmpty();
});

it('contact error pattern matches correctly', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%Error500%'")
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->status()->toBe(500)
        ->and($response->data())
        ->toHaveKey('error')
        ->error->toBe('INTERNAL_SERVER_ERROR');
});

it('registry creates valid single contact response', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%Michael Dyrynda%'")
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->status()->toBe(200)
        ->and($response->data())
        ->totalSize->toBe(1)
        ->done->toBeTrue()
        ->records->toHaveCount(1)
        ->records->{0}->toHaveKeys([
            'Id',
            'Email',
            'FirstName',
            'LastName',
        ]);
});

it('registry creates valid multiple contact response', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE FirstName LIKE '%Michael%'")
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->status()->toBe(200)
        ->and($response->data())
        ->totalSize->toBe(3)
        ->done->toBeTrue()
        ->records->toHaveCount(3);
});

it('registry creates valid empty response', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%NonExistent%'")
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->status()->toBe(200)
        ->and($response->data())
        ->totalSize->toBe(0)
        ->done->toBeTrue()
        ->records->toBeEmpty();
});

it('registry creates valid error response', function () {
    $pendingRequest = new PendingRequest(
        connector: new SalesforceApiConnector(),
        request: new ExecuteQuery("SELECT Id, FirstName, LastName FROM Contact WHERE Email LIKE '%Error500%'")
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->status()->toBe(500)
        ->and($response->data())
        ->toHaveKey('error')
        ->error->toBe('INTERNAL_SERVER_ERROR');
});

it('auth success pattern works', function () {
    $request = new LoginApiUser();
    $request->body()->merge([
        'username' => 'test@success.com',
        'password' => 'password',
        'grant_type' => 'password',
    ]);

    $pendingRequest = new PendingRequest(
        connector: new SalesforceOAuthLoginConnector(),
        request: $request
    );

    $response = $this->registry->findResponse($pendingRequest);

    expect($response)
        ->not->toBeNull()
        ->status()->toBe(200)
        ->and($response->data())
        ->toHaveKeys([
            'access_token',
            'instance_url',
            'token_type',
        ])
        ->token_type->toBe('Bearer');
});

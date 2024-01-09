<?php

declare(strict_types=1);

use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
)->group('SimpleKyc');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('searches for business entities', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-search-nodifi'), 200),
    ]);

    $response = $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ], $this->authenticateAsActor())
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('handles a login failure', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-credentials'), 200),
    ]);

    $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles a search failure', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-invalid'), 400),
    ]);

    $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles a credentials failure', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-subscription-key'), 401),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-invalid-subscription-key'), 401),
    ]);

    $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles an unauthorised failure', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-unauthorised'), 401),
    ]);

    $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles a 500 error', function () {
    Saloon::fake([
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-error'), 500),
        new MockResponse($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
        new MockResponse($this->fixture('simplekyc-verify-api-response-error'), 500),
    ]);

    $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ], $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('authorises user', function () {
    $this
        ->postJson(route('kyc.search'), [
            'searchTerm' => 'Nodifi',
        ])
        ->assertUnauthorized();
});

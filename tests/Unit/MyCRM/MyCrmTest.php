<?php

declare(strict_types=1);

use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Health\AuthenticatedPingRequest;
use App\MyCRM\Requests\Health\PingRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe(MyCrm::class, function () {
    it('does not require a x-on-behalf-of-user-id header for unauthenticated requests', function () {
        ($connector = test()->mycrmClient([
            PingRequest::class => MockResponse::make(status: 200),
        ]))->send(new PingRequest());

        $connector->getMockClient()->assertSent(PingRequest::class);
    });

    it('requires a x-on-behalf-of-user-id header be set when sending requests', function () {
        test()->mycrmClient()->send(new AuthenticatedPingRequest());
    })->throws(RuntimeException::class, '`X-On-Behalf-Of-User-Id` header is not set');

    it('sends a request when the x-on-behalf-of-user-id header is set', function () {
        $connector = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            AuthenticatedPingRequest::class => MockResponse::make(status: 200),
        ])->onBehalfOfUser(1128015);

        $connector->send(new AuthenticatedPingRequest());

        tap($connector->getMockClient(), function (MockClient $client) {
            $client->assertSent(GetClientCredentialsTokenRequest::class);
            $client->assertSent(AuthenticatedPingRequest::class);
        });
    });
});

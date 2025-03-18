<?php

declare(strict_types=1);

use App\MyCRM\Data\Health\PingData;
use App\MyCRM\Requests\Health as Requests;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Tests\MyCrmFixture;
use Tests\TestCase;

uses(TestCase::class)->group('MyCRM');

describe('Health resource', function () {
    it('can ping the mycrm api', function () {
        $client = test()->mycrmClient([
            Requests\PingRequest::class => MockResponse::fixture('mycrm/nodifi/health/unauthenticated-ping-response'),
        ]);

        expect($client->health()->ping())
            ->toBeInstanceOf(PingData::class)
            ->success->toBeTrue()
            ->onBehalfOfUserId->toBeNull();
    });

    it('can ping the mycrm api with auth', function () {
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/health/authenticated-ping-auth'),
            Requests\AuthenticatedPingRequest::class => MockResponse::fixture('mycrm/nodifi/health/authenticated-ping-authenticated-response'),
        ])->onBehalfOfUser(123);

        expect($client->health()->authenticatedPing())
            ->toBeInstanceOf(PingData::class)
            ->success->toBeTrue()
            ->onBehalfOfUserId->toBeNull();
    });
});

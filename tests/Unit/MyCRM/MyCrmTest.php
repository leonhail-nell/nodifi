<?php

declare(strict_types=1);

use App\Enums\MyCRM\RequestHeader;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Exceptions\MyCrmRequestException;
use App\MyCRM\MyCrm;
use App\MyCRM\Requests\Contacts\CreatePersonContactRequest;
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
    })->throws(RuntimeException::class, sprintf('`%s` header is not set', RequestHeader::OnBehalfOfUser->value));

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

    it('presents standardised errors from mycrm', function () {
        /** @var \App\MyCRM\MyCrm */
        $client = test()->mycrmClient([
            GetClientCredentialsTokenRequest::class => MockResponse::make([
                'access_token' => 'test_access_token',
            ], status: 200),
            CreatePersonContactRequest::class => MockResponse::make([
                'type' => 'https://tools.ietf.org/html/rfc9110#section-15.5.1',
                'title' => 'Validation Error',
                'status' => 400,
                'detail' => 'LastName is required',
            ], status: 400),
        ])->onBehalfOfUser(1128015);

        $client->people()->create(new CreatePersonData(
            email: 'first.name@nodifi.test',
            allocatedAdviserId: 1128015,
            gender: null,
            mobilePhone: '0498765432',
            firstName: 'First',
            middleName: '',
            lastName: '',
            dateOfBirth: null,
            title: '',
            addresses: [],
        ));
    })->throws(MyCrmRequestException::class, 'Validation Error: LastName is required');
});

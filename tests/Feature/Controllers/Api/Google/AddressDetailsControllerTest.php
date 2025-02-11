<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Google;

use App\Google\SaloonRequests\PlacesRequest;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class
)->group('Google Places');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('can handle address details from a multitude of places and will cache the id for subsequent calls', function (array $place) {
    Saloon::fake([
        PlacesRequest::class => MockResponse::fixture(
            "google-places/places-successful-request-{$place['id']}"
        ),
    ]);

    for ($i = 0; $i < 3; $i++) {
        $this->getJson(
            route('api.v2.address-search.address-details', ['placeId' => $place['id']]),
            $this->authenticateAsActor()
        )
            ->assertOk()
            ->assertJson($place);
    }

    Saloon::assertSentCount(1);
})->with('placesProvider');

it('should not cache an error response', function (int $error, string $placeId) {
    Saloon::fake([
        new MockResponse([], $error),
        MockResponse::fixture(
            "google-places/places-successful-request-{$placeId}"
        ),
    ]);

    $this->getJson(
        route('api.v2.address-search.address-details', ['placeId' => $placeId]),
        $this->authenticateAsActor()
    )->assertStatus($error);

    $this->getJson(
        route('api.v2.address-search.address-details', ['placeId' => $placeId]),
        $this->authenticateAsActor()
    )->assertOk();

    Saloon::assertSentCount(2);
})->with('errorResponseProvider');

it('can handle an invalid place id if provided by the client and returns a status 400', function () {
    Saloon::fake([
        PlacesRequest::class => new MockResponse([], Response::HTTP_BAD_REQUEST),
    ]);

    $this->getJson(
        route('api.v2.address-search.address-details', ['placeId' => 'incorrect_place_id']),
        $this->authenticateAsActor()
    )->assertBadRequest();
});

it('can handle an invalid token request if API_KEY not supplied', function () {
    Saloon::fake([
        PlacesRequest::class => new MockResponse([], Response::HTTP_FORBIDDEN),
    ]);

    $this->getJson(
        route('api.v2.address-search.address-details', ['placeId' => 'incorrect_place_id']),
        $this->authenticateAsActor()
    )->assertStatus(500);
});

it('returns an unauthorised response if the user is not authenticated and using a valid place id', function () {
    $this->getJson(
        route('api.v2.address-search.address-details', ['placeId' => 'Eih1MS8yNjIgTWFyaW9uIFJvYWQsIE5ldGxleSBTQSwgQXVzdHJhbGlhIh4aHAoWChQKEgn1quk8ZMWwahHcfeJc32my1BICdTE']),
    )->assertUnauthorized();

    Saloon::assertNotSent(PlacesRequest::class);
});

dataset('errorResponseProvider', function () {
    yield 'rejects_http_bad_request' => [
        Response::HTTP_BAD_REQUEST,
        'EjJ1bml0IDEvMjYyIE1hcmlvbiBCYXkgUm9hZCwgQ29wcGluZyBUQVMsIEF1c3RyYWxpYSI9GjsKMRIvChQKEgk3JvPQ7_FtqhE6d9eQH_gxuhCGAioUChIJCZFl6R7ybaoRUPLnMmm6vA0SBnVuaXQgMQ',
    ];

    yield 'rejects_http_internal_server_error' => [
        Response::HTTP_INTERNAL_SERVER_ERROR,
        'EjJ1bml0IDEvMjYyIE1hcmlvbiBCYXkgUm9hZCwgQ29wcGluZyBUQVMsIEF1c3RyYWxpYSI9GjsKMRIvChQKEgk3JvPQ7_FtqhE6d9eQH_gxuhCGAioUChIJCZFl6R7ybaoRUPLnMmm6vA0SBnVuaXQgMQ',
    ];
});

dataset('placesProvider', [
    'address_with_unit_subpremise' => [
        [
            'id' => 'Eit1MS8yNjIgTWFyaW9uIFJkLCBOZXRsZXkgU0EgNTAzNywgQXVzdHJhbGlhIh4aHAoWChQKEgn1quk8ZMWwahHcfeJc32my1BICdTE',
            'streetNumber' => 'U1/262',
            'streetName' => 'Marion',
            'streetType' => 'Road',
            'suburb' => 'Netley',
            'state' => 'South Australia',
            'postcode' => '5037',
            'country' => 'Australia',
        ],
    ],

    'address_with_suffix' => [
        [
            'id' => 'ChIJFSQIWwmekGsRKVmIHH-5egk',
            'streetNumber' => '88',
            'streetName' => 'Beardow',
            'streetType' => 'Street West',
            'suburb' => 'Lismore Heights',
            'state' => 'New South Wales',
            'postcode' => '2480',
            'country' => 'Australia',
        ],
    ],

    'new_zealand_address_without_street_number' => [
        [
            'id' => 'EjRGaXJzdCBTdHJlZXQsIExhbnNkb3duZSwgTWFzdGVydG9uIDU4MTAsIE5ldyBaZWFsYW5kIi4qLAoUChIJ-2SsfUQhQW0RljqVAl2pZukSFAoSCaFiAXFnIUFtERDZokNh7wAF',
            'streetNumber' => null,
            'streetName' => 'First',
            'streetType' => 'Street',
            'suburb' => 'Lansdowne, Masterton',
            'state' => 'Wellington',
            'postcode' => '5810',
            'country' => 'New Zealand',
        ],
    ],
]);

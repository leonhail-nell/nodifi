<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Google;

use App\Google\SaloonRequests\AutocompleteRequest;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class
)->group('Google Places');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('displays an array of autocomplete options with valid input and will cache the input for subsequent calls', function (string $input, array $expected) {
    Saloon::fake([
        AutocompleteRequest::class => MockResponse::fixture(
            sprintf(
                'google-places/autocomplete-successful-request-%s',
                sha1($input)
            )),
    ]);

    for ($i = 0; $i < 3; $i++) {
        $this->getJson(
            route('api.v2.address-search.autocomplete', ['addressFragment' => $input]),
            $this->authenticateAsActor()
        )->assertOk()
            ->assertJson($expected);
    }

    Saloon::assertSentCount(1);
})->with('autocompleteExamples');

it('does not cache a request which generates an error response code', function (string $input, array $expected) {
    Saloon::fake([
        new MockResponse([], 500),
        MockResponse::fixture(
            sprintf(
                'google-places/autocomplete-successful-request-%s',
                sha1($input)
            )),
    ]);

    $this->getJson(
        route('api.v2.address-search.autocomplete', ['addressFragment' => $input]),
        $this->authenticateAsActor()
    )->assertStatus(500);

    $this->getJson(
        route('api.v2.address-search.autocomplete', ['addressFragment' => $input]),
        $this->authenticateAsActor()
    )->assertJson($expected);

    Saloon::assertSentCount(2);
})->with('autocompleteExamples');

it('returns an unauthorised response if the user is not authenticated and using a valid query', function () {
    $this->getJson(
        route('api.v2.address-search.autocomplete', ['addressFragment' => 'U1 262 Marion Road']),
    )->assertUnauthorized();

    Saloon::assertNotSent(AutocompleteRequest::class);
});

dataset('autocompleteExamples', function () {
    yield 'invalid_search_query' => [
        'address_fragment' => 'Fake Street No Returns',
        [],
    ];

    yield 'street_with_suffix_results' => [
        'address_fragment' => '88 Beardow Street',
        [
            [
                'placeId' => 'ChIJ-8xk8AmekGsRbEStXp3il7E',
                'description' => '88 Beardow Street, Lismore Heights NSW, Australia',
            ],
            [
                'placeId' => 'ChIJFSQIWwmekGsRKVmIHH-5egk',
                'description' => '88 Beardow Street West, Lismore Heights NSW, Australia',
            ],
            [
                'placeId' => 'Ei44OCBCZWFyZG93IFJvYWQsIFR1bnRhYmxlIENyZWVrIE5TVywgQXVzdHJhbGlhIi4qLAoUChIJrZ8zUxaXkGsRV26Zvfs90N4SFAoSCU-F9v55l5BrEaD-Q5C0CQYE',
                'description' => '88 Beardow Road, Tuntable Creek NSW, Australia',
            ],
        ],
    ];

    yield 'street_with_subpremise_results' => [
        'address_fragment' => 'Unit 1 262 Marion Road',
        [
            [
                'placeId' => 'Eix1bml0IDEvMjYyIE1hcmlvbiBSb2FkLCBOZXRsZXkgU0EsIEF1c3RyYWxpYSIiGiAKFgoUChIJ9arpPGTFsGoR3H3iXN9pstQSBnVuaXQgMQ',
                'description' => 'unit 1/262 Marion Road, Netley SA, Australia',
            ],
            [
                'placeId' => 'EjJ1bml0IDEvMjYyIE1hcmlvbiBCYXkgUm9hZCwgQ29wcGluZyBUQVMsIEF1c3RyYWxpYSI9GjsKMRIvChQKEgk3JvPQ7_FtqhE6d9eQH_gxuhCGAioUChIJCZFl6R7ybaoRUPLnMmm6vA0SBnVuaXQgMQ',
                'description' => 'unit 1/262 Marion Bay Road, Copping TAS, Australia',
            ],
            [
                'placeId' => 'EjB1bml0IDEvMjYyIE1hcmlvbiBSb2FkLCBNYWRkaW5ndG9uIFdBLCBBdXN0cmFsaWEiLiosChQKEgnpAv1IMb4yKhEu9Ji1c-SFKRIUChIJkXPWOC2-MioRAErfNbXwBAU',
                'description' => 'unit 1/262 Marion Road, Maddington WA, Australia',
            ],
            [
                'placeId' => 'EjJ1bml0IDEvMjYyIE1hcmlvbiBSb2FkLCBDZWRhciBHcm92ZSBRTEQsIEF1c3RyYWxpYSI9GjsKMRIvChQKEgkR2KblyzGRaxFGDlYF7kcbthCGAioUChIJzQxXZzQwkWsR0Uvly98dkZsSBnVuaXQgMQ',
                'description' => 'unit 1/262 Marion Road, Cedar Grove QLD, Australia',
            ],
            [
                'placeId' => 'EjJ1bml0IDEvMjYyIE1hcmlvbiBTdHJlZXQsIEJhbmtzdG93biBOU1csIEF1c3RyYWxpYSI9GjsKMRIvChQKEglZAHt4JrwSaxEARovlZ30BExCGAioUChIJHxpy2yi8EmsRhH2qZp425sgSBnVuaXQgMQ',
                'description' => 'unit 1/262 Marion Street, Bankstown NSW, Australia',
            ],
        ],
    ];

    yield 'street_with_mixed_country_results' => [
        'address_fragment' => '22 First Street Wellington',
        [
            [
                'placeId' => 'ChIJWw5Ej0QhQW0R_l8v7Y5YAz4',
                'description' => '22 First Street, Lansdowne, Masterton, Wellington, New Zealand',
            ],
            [
                'placeId' => 'EjoyMiBGaXJzdCBTdHJlZXQsIFBhcmFkaXNlIEJlYWNoIFdlbGxpbmd0b24sIFZJQywgQXVzdHJhbGlhIjASLgoUChIJI2CJ1IsaL2sRIPejDqR5BRMQFioUChIJPUQPaooaL2sRedQ3ekGsmVs',
                'description' => '22 First Street, Paradise Beach Wellington, VIC, Australia',
            ],
            [
                'placeId' => 'ChIJAZLo_4MaL2sR85xUcowT2LQ',
                'description' => '22 First St, Paradise Beach Wellington, VIC, Australia',
            ],
            [
                'placeId' => 'EjYyMiBGaXJzdCBTdHJlZXQsIExvY2ggU3BvcnQgV2VsbGluZ3RvbiwgVklDLCBBdXN0cmFsaWEiLiosChQKEgkVZ12j7HQvaxEJx3MGWoC3oxIUChIJjRn1m7oLL2sR4GKgMKR5BQQ',
                'description' => '22 First Street, Loch Sport Wellington, VIC, Australia',
            ],
            [
                'placeId' => 'EjkyMiBPbGQgU3RhdGUgSGlnaHdheSAxc3QsIMWMdGFraSwgV2VsbGluZ3RvbiwgTmV3IFplYWxhbmQiMBIuChQKEgnBbma015BAbRFd8OaQzRUw6BAWKhQKEgnZECGiFJhAbRGixp9pTJFHhg',
                'description' => '22 Old State Highway 1st, Ōtaki, Wellington, New Zealand',
            ],
        ],
    ];
});

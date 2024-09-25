<?php

declare(strict_types=1);

use App\Nodifi\Abr\Requests\SearchByAcn;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Abr');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('searches for business entities', function () {
    Saloon::fake([
        SearchByAcn::class => MockResponse::fixture('abr/acn-search-619419028'),
    ]);

    Passport::actingAs($this->resolveActor('user'));

    $response = getJson(
        uri: route('api.v2.abr.search.acn', [
            'searchTerm' => '19619419028',
        ]),
    )
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('handles a 500 error', function () {
    Saloon::fake([
        SearchByAcn::class => MockResponse::fixture('abr/abr-api-response-error'),
    ]);

    $this
        ->getJson(route('api.v2.abr.search.acn', [
            'searchTerm' => '19619419028',
        ]), $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

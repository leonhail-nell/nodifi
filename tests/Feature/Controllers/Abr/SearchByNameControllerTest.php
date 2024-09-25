<?php

declare(strict_types=1);

use App\Nodifi\Abr\Requests\SearchByName;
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
        SearchByName::class => MockResponse::fixture('abr/name-search-nodifi'),
    ]);

    Passport::actingAs($this->resolveActor('user'));

    $response = getJson(
        uri: route('api.v2.abr.search.name', [
            'searchTerm' => 'Nodifi',
        ]),
    )
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('handles a 500 error', function () {
    Saloon::fake([
        SearchByName::class => MockResponse::fixture('abr/abr-api-response-error'),
    ]);

    $this
        ->getJson(route('api.v2.abr.search.name', [
            'searchTerm' => 'Nodifi',
        ]), $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

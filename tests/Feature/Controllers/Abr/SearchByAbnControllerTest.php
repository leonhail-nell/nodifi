<?php

declare(strict_types=1);

use App\Nodifi\Abr\Requests\SearchByAbn;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Abr');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('searches for business abn entity', function () {
    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
    ]);

    $response = $this
        ->getJson(route('api.v2.abr.search.abn', [
            'searchTerm' => '19619419028',
        ]), $this->authenticateAsActor())
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('handles a 500 error', function () {
    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abr-api-response-error'),
    ]);

    $this
        ->getJson(route('api.v2.abr.search.abn', [
            'searchTerm' => '19619419028',
        ]), $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

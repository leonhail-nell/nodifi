<?php

declare(strict_types=1);

use App\Nodifi\Abr\Requests\SearchByAbn;
use App\Nodifi\Abr\Requests\SearchByAcn;
use App\Nodifi\Abr\Requests\SearchByName;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Abr');

beforeEach(function () {
    $this->actor = $this->resolveActor('admin');
});

it('searches for business entities', function () {
    Saloon::fake([
        SearchByName::class => MockResponse::fixture('abr/name-search-nodifi'),
    ]);

    $response = $this
        ->getJson(route('abr.search', [
            'type' => 'name',
            'searchTerm' => 'Nodifi',
        ]), $this->authenticateAsActor())
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('searches for business abn entity', function () {
    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
    ]);

    $response = $this
        ->getJson(route('abr.search', [
            'type' => 'abn',
            'searchTerm' => '19619419028',
        ]), $this->authenticateAsActor())
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('searches for business acn entity', function () {
    Saloon::fake([
        SearchByAcn::class => MockResponse::fixture('abr/acn-search-619419028'),
    ]);

    $response = $this
        ->getJson(route('abr.search', [
            'type' => 'acn',
            'searchTerm' => '619419028',
        ]), $this->authenticateAsActor())
        ->assertOk();

    expect($response->json())->toMatchSnapshot();
});

it('handles a 500 error', function () {
    Saloon::fake([
        SearchByName::class => MockResponse::fixture('abr/abr-api-response-error'),
    ]);

    $this
        ->getJson(route('abr.search', [
            'searchTerm' => 'Nodifi',
        ]), $this->authenticateAsActor())
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

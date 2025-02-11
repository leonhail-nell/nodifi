<?php

declare(strict_types=1);

use App\Nodifi\Abr\Exceptions\AbrClientException;
use App\Nodifi\Abr\Requests\SearchByAbn;
use App\Nodifi\Abr\Requests\SearchByAcn;
use App\Nodifi\Abr\Requests\SearchByName;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\Unit\Abr\AbrTestCase;

uses(
    AbrTestCase::class,
    HasPayloads::class,
    MatchesSnapshots::class,
);

it('can hit the search by name endpoint', function () {
    Saloon::fake([
        SearchByName::class => MockResponse::fixture('abr/name-search-nodifi'),
    ]);

    $response = $this->client->searchByName(
        searchTerm: 'nodifi',
        activeAbn: false,
        state: null,
        postcode: ''
    );

    $this->assertMatchesSnapshot($response);
});

it('can hit the search by abn endpoint', function () {
    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abn-search-19619419028'),
    ]);

    $response = $this->client->searchByAbn('19619419028');

    $this->assertMatchesSnapshot($response);
});

it('can hit the search by acn endpoint', function () {
    Saloon::fake([
        SearchByAcn::class => MockResponse::fixture('abr/acn-search-619419028'),
    ]);

    $response = $this->client->searchByAcn('619419028');

    $this->assertMatchesSnapshot($response);
});

it('handles server errors', function () {
    $this->expectException(AbrClientException::class);

    Saloon::fake([
        SearchByAbn::class => MockResponse::fixture('abr/abr-api-response-error'),
    ]);

    $this->client->searchByAbn('nodifi');
});

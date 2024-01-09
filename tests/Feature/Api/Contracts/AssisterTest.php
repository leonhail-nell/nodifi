<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Assister;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('returns the paginated list of assiter', function (): void {
    $this
        ->withResourceType('assisters')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/assister.index.json');
});

it('sets valid assister slug enum values', function (?string $assisterSlug): void {
    $assiter = Assister::firstWhere('slug', $assisterSlug);

    $this
        ->withResourceType('assisters')
        ->doRead((string) $assiter->getKey())
        ->assertOk()
        ->assertFetchedOne($assiter)
        ->assertJsonSchema('schemas/assister.show.json');
})->with('assisterSlugProvider');

dataset('assisterSlugProvider', function () {
    yield 'nodifi-referral-hub' => ['nodifi-referral-hub'];
    yield 'nectar-referral-hub' => ['nectar-referral-hub'];
});

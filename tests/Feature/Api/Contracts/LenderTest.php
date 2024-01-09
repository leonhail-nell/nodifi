<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Lender;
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

it('returns the paginated list of lenders', function (): void {
    $this
        ->withResourceType('lenders')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/lender.index.json');
});

it('checks the schema format of a single lender', function (): void {
    /** @var \App\Models\Application\Lender $lender */
    $lender = Lender::factory()->create();

    $this
        ->withResourceType('lenders')
        ->doRead($lender->getKey())
        ->assertOk()
        ->assertFetchedOne($lender)
        ->assertJsonSchema('schemas/lender.show.json');
});

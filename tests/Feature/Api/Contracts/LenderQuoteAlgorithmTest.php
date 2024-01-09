<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\LenderQuoteAlgorithm;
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

it('returns the paginated list of lender quote algorithms', function (): void {
    $this
        ->withResourceType('lender-quote-algorithms')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/lender-quote-algorithm.index.json');
});

it('checks the schema format of a single lender quote algorithm', function (): void {
    /** @var \App\Models\LenderQuoteAlgorithm\Term $lenderQuoteAlgorithm */
    $lenderQuoteAlgorithm = LenderQuoteAlgorithm::factory()->create();

    $this
        ->withResourceType('lender-quote-algorithms')
        ->doRead($lenderQuoteAlgorithm->getKey())
        ->assertOk()
        ->assertFetchedOne($lenderQuoteAlgorithm)
        ->assertJsonSchema('schemas/lender-quote-algorithm.show.json');
});

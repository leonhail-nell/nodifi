<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\LenderQuoteAlgorithm;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class LenderQuoteAlgorithmTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_lender_quote_algorithms(): void
    {
        $this
            ->withResourceType('lender-quote-algorithms')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/lender-quote-algorithm.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_single_lender_quote_algorithm(): void
    {
        /** @var \App\Models\LenderQuoteAlgorithm\Term $lenderQuoteAlgorithm */
        $lenderQuoteAlgorithm = LenderQuoteAlgorithm::factory()->create();

        $this
            ->withResourceType('lender-quote-algorithms')
            ->doRead($lenderQuoteAlgorithm->getKey())
            ->assertOk()
            ->assertFetchedOne($lenderQuoteAlgorithm)
            ->assertJsonSchema('schemas/lender-quote-algorithm.show.json');
    }
}

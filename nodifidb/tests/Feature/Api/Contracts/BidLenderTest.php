<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class BidLenderTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_bid_lenders()
    {
        /** @var \App\Models\Application\BidLender $bidLender */
        $bidLender = FactoryHelpers::factory('bid-lenders', 2)->create();

        $this
            ->withResourceType('bid-lenders')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($bidLender)
            ->assertJsonSchema('schemas/bid-lender.index.json');
    }

    /** @test */
    public function it_checks_the_schema_format_of_a_bid_lender()
    {
        /* @var \App\Models\Application\BidLender $bidLender */
        $bidLender = FactoryHelpers::factory('bid-lenders')->create();

        $this
            ->withResourceType('bid-lenders')
            ->doRead($bidLender->getKey())
            ->assertOk()
            ->assertFetchedOne($bidLender)
            ->assertJsonSchema('schemas/bid-lender.show.json');
    }

    /**
     * @test
     *
     * @dataProvider paymentTermsDataProvider
     */
    public function it_sets_valid_payment_terms_enum_values(?string $paymentTerms)
    {
        /* @var \App\Models\Application\BidLender $bidLender */
        $bidLender = FactoryHelpers::factory('bid-lenders')->create([
            'payment_terms' => $paymentTerms,
        ]);

        $this
            ->withResourceType('bid-lenders')
            ->doRead($bidLender->getKey())
            ->assertOk()
            ->assertFetchedOne($bidLender)
            ->assertJsonSchema('schemas/bid-lender.show.json');
    }

    public function paymentTermsDataProvider(): iterable
    {
        yield 'In Arrears' => ['In Arrears'];
        yield 'In Advance' => ['In Advance'];
        yield 'Null' => [null];
    }
}

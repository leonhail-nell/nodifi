<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Reference;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class ReferenceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_references(): void
    {
        /** @var \App\Models\Application\Reference $reference */
        $reference = Reference::factory()->times(2)->create();

        $this
            ->withResourceType('references')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($reference)
            ->assertJsonSchema('schemas/reference.index.json');
    }

    /**
     * @test
     *
     * @dataProvider relationshipDataProvider
     */
    public function it_sets_valid_relationship_enum_values(?string $relationship): void
    {
        /** @var \App\Models\Application\Reference $reference */
        $reference = Reference::factory()->create([
            'relationship' => $relationship,
        ]);

        $this
            ->withResourceType('references')
            ->doRead($reference->getKey())
            ->assertOk()
            ->assertFetchedOne($reference)
            ->assertJsonSchema('schemas/reference.show.json');
    }

    /**
     * @test
     *
     * @dataProvider isBusinessDataProvider
     */
    public function it_sets_valid_is_business_enum_values(?string $isBusiness): void
    {
        /** @var \App\Models\Application\Reference $reference */
        $reference = Reference::factory()->create([
            'is_business' => $isBusiness,
        ]);

        $this
            ->withResourceType('references')
            ->doRead($reference->getKey())
            ->assertOk()
            ->assertFetchedOne($reference)
            ->assertJsonSchema('schemas/reference.show.json');
    }

    public function relationshipDataProvider(): iterable
    {
        yield 'Friend' => ['Friend'];
        yield 'Family Member' => ['Family Member'];
        yield 'Accountant' => ['Accountant'];
        yield 'Landlord - RE Agent' => ['Landlord - RE Agent'];
        yield 'Landlord - Private' => ['Landlord - Private'];
        yield 'Trade' => ['Trade'];
        yield 'Work Colleague' => ['Work Colleague'];
        yield 'Null' => [null];
    }

    public function isBusinessDataProvider(): iterable
    {
        yield 'Yes' => ['Yes'];
        yield 'No' => ['No'];
        yield 'Null' => [null];
    }
}

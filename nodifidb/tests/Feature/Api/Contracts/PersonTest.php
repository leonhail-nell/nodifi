<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class PersonTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_people()
    {
        /** @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people', 2)->create();

        $this
            ->withResourceType('people')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($people)
            ->assertJsonSchema('schemas/person.index.json');
    }

    /**
     * @test
     * @dataProvider medicareColourOfCardProvider
     */
    public function it_sets_valid_medicare_colour_of_card_enum_values(?string $colour)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'medicare_colour_of_card' => $colour,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    /**
     * @test
     * @dataProvider validCountriesDataProvider
     */
    public function it_sets_valid_passport_country_of_issue_enum_values(?string $country)
    {
        /* @var \App\Models\Application\Person $people */
        $people = FactoryHelpers::factory('people')->create([
            'passport_country_of_issue' => $country,
        ]);

        $this
            ->withResourceType('people')
            ->doRead($people->getKey())
            ->assertOk()
            ->assertFetchedOne($people)
            ->assertJsonSchema('schemas/person.show.json');
    }

    public function medicareColourOfCardProvider(): iterable
    {
        yield 'Green' => ['Green'];
        yield 'Blue' => ['Blue'];
        yield 'Yellow' => ['Yellow'];
        yield 'Null' => [null];
    }

    public function validCountriesDataProvider(): iterable
    {
        yield 'Australia' => ['Australia'];
        yield 'New Zealand' => ['New Zealand'];
        yield 'South Korea' => ['South Korea'];
        yield 'Null' => [null];
    }
}

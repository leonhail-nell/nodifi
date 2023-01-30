<?php

namespace Tests\Feature\Api\Contracts;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class AssisterTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_the_paginated_list_of_assiter()
    {
        $this
            ->withResourceType('assisters')
            ->doSearch()
            ->assertOk()
            ->assertJsonSchema('schemas/assister.index.json');
    }

    /**
     * @test
     *
     * @dataProvider assisterSlugProvider
     */
    public function it_sets_valid_assister_slug_enum_values(?string $assisterSlug)
    {
        $assiter = Resources::assisters()->firstWhere('slug', $assisterSlug);

        $this
            ->withResourceType('assisters')
            ->doRead((string) $assiter->getKey())
            ->assertOk()
            ->assertFetchedOne($assiter)
            ->assertJsonSchema('schemas/assister.show.json');
    }

    public function assisterSlugProvider(): iterable
    {
        yield 'nodifi-referral-hub' => ['nodifi-referral-hub'];
        yield 'nectar-referral-hub' => ['nectar-referral-hub'];
    }
}

<?php

namespace Tests\Feature\Api\Contracts;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class ApplicationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_returns_an_individual_application()
    {
        /* @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->getKey())
            ->assertOk()
            ->assertFetchedOne($application)
            ->assertJsonSchema('schemas/application.show.json');
    }

    /** @test */
    public function it_returns_the_paginated_list_of_applications()
    {
        /* @var \Illuminate\Database\Collection<array-key, \App\Models\Application\Application> $applications */
        $applications = FactoryHelpers::factory('applications', 2)->create();

        $this
            ->withResourceType('applications')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($applications)
            ->assertJsonSchema('schemas/application.index.json');
    }
}

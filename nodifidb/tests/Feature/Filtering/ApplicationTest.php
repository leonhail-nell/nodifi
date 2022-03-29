<?php

namespace Tests\Feature\Filtering;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

final class ApplicationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    /** @test */
    public function it_locates_a_specific_application()
    {
        $application = FactoryHelpers::factory('applications')->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id={$application->id}]"]])
            ->assertOk()
            ->assertFetchedMany($application);
    }

    /** @test */
    public function it_does_not_locate_a_specific_application()
    {
        $application = FactoryHelpers::factory('applications')->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id!={$application->id}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /** @test */
    public function it_locates_an_application_greater_than_a_given_id()
    {
        $application = FactoryHelpers::factory('applications')->create();

        Passport::actingAs($this->resolveActor('admin'));

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id>{$application->id}]"]])
            ->assertOk()
            ->assertFetchedNone();

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id>{--$application->id}]"]])
            ->assertOk()
            ->assertFetchedMany($application);
    }
}

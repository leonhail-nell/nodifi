<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Application;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Filtering
 * @group Application
 */
class ApplicationResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected Application $resource;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));

        $this->resource = FactoryHelpers::factory('applications')->create();
    }

    /** @test */
    public function it_locates_a_specific_application()
    {
        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id={$this->resource->getKey()}]"]])
            ->assertOk()
            ->assertFetchedMany($this->resource);
    }

    /** @test */
    public function it_does_not_locate_a_specific_application()
    {
        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id!={$this->resource->getKey()}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /** @test */
    public function it_locates_an_application_greater_than_a_given_id()
    {
        $search = $this->resource->getKey();
        $search--;

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id>{$search}]"]])
            ->assertOk()
            ->assertFetchedMany($this->resource);

        $search++;

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id>{$search}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /** @test */
    public function it_locates_an_application_less_than_a_given_id()
    {
        $search = $this->resource->getKey();
        $search++;

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id<{$search}]"]])
            ->assertOk()
            ->assertFetchedMany($this->resource);

        $search--;

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id<{$search}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /** @test */
    public function it_locates_an_application_greater_than_or_equal_to_a_given_id()
    {
        $search = $this->resource->getKey();

        for ($i = $search - 1; $i <= $this->resource->getKey(); $i++) {
            $this
                ->withResourceType('applications')
                ->doSearch(['filter' => ["[id>={$i}]"]])
                ->assertOk()
                ->assertFetchedMany($this->resource);
        }

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id>={$i}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /** @test */
    public function it_locates_an_application_less_than_or_equal_to_a_given_id()
    {
        $search = $this->resource->getKey();

        for ($i = $search + 1; $i >= $this->resource->getKey(); $i--) {
            $this
                ->withResourceType('applications')
                ->doSearch(['filter' => ["[id<={$i}]"]])
                ->assertOk()
                ->assertFetchedMany($this->resource);
        }

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id<={$i}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /** @test */
    public function it_locates_an_application_like_a_given_id()
    {
        $search = substr((string) $this->resource->getKey(), 0, -1);

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id~{$search}]"]])
            ->assertOk()
            ->assertFetchedMany($this->resource);
    }

    /** @test */
    public function it_locates_an_application_not_like_a_given_id()
    {
        $search = substr((string) $this->resource->getKey(), 0, -1);

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id!~{$search}]"]])
            ->assertOk()
            ->assertFetchedNone();

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ['[id!~NODIFI]']])
            ->assertOk()
            ->assertFetchedMany($this->resource);
    }

    /** @test */
    public function it_locates_an_application_using_a_logical_or()
    {
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id={$this->resource->getKey()},guid={$application->guid}]"]])
            ->assertOk()
            ->assertFetchedMany([$this->resource, $application]);
    }

    /** @test */
    public function it_locates_an_application_using_a_logical_and()
    {
        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id={$this->resource->getKey()};guid={$this->resource->guid}]"]])
            ->assertOk()
            ->assertFetchedMany($this->resource);
    }

    /** @test */
    public function it_locates_an_application_using_combined_logical_conditions()
    {
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doSearch(['filter' => ["[id={$this->resource->getKey()};guid={$this->resource->guid}],[id={$application->getKey()};guid={$application->guid}]"]])
            ->assertOk()
            ->assertFetchedMany([$this->resource, $application]);
    }
}

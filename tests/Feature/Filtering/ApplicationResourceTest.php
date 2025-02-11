<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Application;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\TenantedTestCase;

#[Group('Filtering')]
#[Group('Application')]
class ApplicationResourceTest extends TenantedTestCase
{
    use FiltersJsonApiRequests;
    use MakesJsonApiRequests;

    protected Application $resource;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));

        $this->resource = Application::factory()->create(['id' => '987']);
    }

    #[Test]
    public function it_locates_a_specific_application(): void
    {
        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id={$this->resource->getKey()}]")
            ->assertFetchedMany($this->resource);
    }

    #[Test]
    public function it_does_not_locate_a_specific_application(): void
    {
        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id!={$this->resource->getKey()}]")
            ->assertFetchedNone();
    }

    #[Test]
    public function it_locates_an_application_greater_than_a_given_id(): void
    {
        $search = $this->resource->getKey();
        $search--;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id>{$search}]")
            ->assertFetchedMany($this->resource);

        $search++;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id>{$search}]")
            ->assertFetchedNone();
    }

    #[Test]
    public function it_locates_an_application_less_than_a_given_id(): void
    {
        $search = $this->resource->getKey();
        $search++;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id<{$search}]")
            ->assertFetchedMany($this->resource);

        $search--;

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id<{$search}]")
            ->assertFetchedNone();
    }

    #[Test]
    public function it_locates_an_application_greater_than_or_equal_to_a_given_id(): void
    {
        $search = $this->resource->getKey();

        for ($i = $search - 1; $i <= $this->resource->getKey(); $i++) {
            $this
                ->withResourceType('applications')
                ->searchWithFilter("[id>={$i}]")
                ->assertFetchedMany($this->resource);
        }

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id>={$i}]")
            ->assertFetchedNone();
    }

    #[Test]
    public function it_locates_an_application_less_than_or_equal_to_a_given_id(): void
    {
        $search = $this->resource->getKey();

        for ($i = $search + 1; $i >= $this->resource->getKey(); $i--) {
            $this
                ->withResourceType('applications')
                ->searchWithFilter("[id<={$i}]")
                ->assertFetchedMany($this->resource);
        }

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id<={$i}]")
            ->assertFetchedNone();
    }

    #[Test]
    public function it_locates_an_application_like_a_given_id(): void
    {
        $search = substr((string) $this->resource->getKey(), 0, -1);

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id~{$search}]")
            ->assertFetchedMany($this->resource);
    }

    #[Test]
    public function it_locates_an_application_not_like_a_given_id(): void
    {
        $search = substr((string) $this->resource->getKey(), 0, -1);

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id!~{$search}]")
            ->assertFetchedNone();

        $this
            ->withResourceType('applications')
            ->searchWithFilter('[id!~NODIFI]')
            ->assertFetchedMany($this->resource);
    }

    #[Test]
    public function it_locates_an_application_using_a_logical_or(): void
    {
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id={$this->resource->getKey()},guid={$application->guid}]")
            ->assertFetchedMany([$this->resource, $application]);
    }

    #[Test]
    public function it_locates_an_application_using_a_logical_and(): void
    {
        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id={$this->resource->getKey()};guid={$this->resource->guid}]")
            ->assertFetchedMany($this->resource);
    }

    #[Test]
    public function it_locates_an_application_using_combined_logical_conditions(): void
    {
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->searchWithFilter("[id={$this->resource->getKey()};guid={$this->resource->guid}],[id={$application->getKey()};guid={$application->guid}]")
            ->assertFetchedMany([$this->resource, $application]);
    }
}

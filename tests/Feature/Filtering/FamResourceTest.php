<?php

namespace Tests\Feature\Filtering;

use App\Models\Application\Address;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\FiltersJsonApiRequests;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

#[Group('Filtering')]
#[Group('FAM')]
final class FamResourceTest extends TenantedTestCase
{
    use FiltersJsonApiRequests;
    use MakesJsonApiRequests;
    use YieldsResources;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));

        // Remove FAM resources created by test seeder.
        Address::query()->delete();
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_specific_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create();

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id={$entity->getKey()}]")
            ->assertFetchedMany($entity);
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_does_not_locate_a_specific_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create();

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id!={$entity->getKey()}]")
            ->assertOk()
            ->assertFetchedNone();
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_resource_greater_than_a_given_id(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create();

        $search = $entity->getKey();

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id>{$search}]")
            ->assertFetchedNone();

        // Decrement the ID so the application isn't found
        $search--;

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id>{$search}]")
            ->assertFetchedMany($entity);
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_resource_less_than_a_given_id(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create();

        $search = $entity->getKey();

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id<{$search}]")
            ->assertFetchedNone();

        // Increment the ID so the application is found
        $search++;

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id<{$search}]")
            ->assertFetchedMany($entity);
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_resource_greater_than_or_equal_to_a_given_id(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create();

        $search = $entity->getKey();

        for ($i = $search - 1; $i <= $entity->getKey(); $i++) {
            $this
                ->withResourceType($resource)
                ->searchWithFilter("[id>={$i}]")
                ->assertFetchedMany($entity);
        }

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id>={$i}]")
            ->assertFetchedNone();
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_resource_less_than_or_equal_to_a_given_id(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create();

        $search = $entity->getKey();

        for ($i = $search + 1; $i >= $entity->getKey(); $i--) {
            $this
                ->withResourceType($resource)
                ->searchWithFilter("[id<={$i}]")
                ->assertFetchedMany($entity);
        }

        $this
            ->withResourceType($resource)
            ->searchWithFilter("[id<={$i}]")
            ->assertFetchedNone();
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_resource_like_a_given_id(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create(['id' => '123']);

        $this
            ->withResourceType($resource)
            ->searchWithFilter('[id~12]')
            ->assertFetchedMany($entity);
    }

    #[DataProvider('famResourceProvider')]
    #[Test]
    public function it_locates_a_resource_not_like_a_given_id(
        string $resource,
        string $method,
        string $relationship,
        string $model,
    ): void {
        $entity = $model::factory()->create(['id' => '123']);

        $this
            ->withResourceType($resource)
            ->searchWithFilter('[id!~12]')
            ->assertFetchedNone();

        $this
            ->withResourceType($resource)
            ->searchWithFilter('[id!~NODIFI]')
            ->assertFetchedMany($entity);
    }
}

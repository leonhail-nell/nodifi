<?php

namespace Tests\Feature\Filtering;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

final class FamResourceTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use YieldsResources;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_specific_resource(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $this
            ->withoutExceptionHandling()
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id={$entity->getKey()}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_does_not_locate_a_specific_resource(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id!={$entity->getKey()}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_resource_greater_than_a_given_id(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $search = $entity->getKey();

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id>{$search}]"]])
            ->assertOk()
            ->assertFetchedNone();

        // Decrement the ID so the application isn't found
        $search--;

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id>{$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_resource_less_than_a_given_id(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $search = $entity->getKey();

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id<{$search}]"]])
            ->assertOk()
            ->assertFetchedNone();

        // Increment the ID so the application is found
        $search++;

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id<{$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_resource_greater_than_or_equal_to_a_given_id(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $search = $entity->getKey();

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id>={$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);

        $search--;

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id>={$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);

        // Increment one higher than the original entity ID
        $search += 2;

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id>={$search}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_resource_less_than_or_equal_to_a_given_id(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $search = $entity->getKey();

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id<={$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);

        $search++;

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id<={$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);

        // Decrement one lower than the original entity ID
        $search -= 2;

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id<={$search}]"]])
            ->assertOk()
            ->assertFetchedNone();
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_resource_like_a_given_id(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $search = substr((string) $entity->getKey(), 0, -1);

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id~{$search}]"]])
            ->assertOk()
            ->assertFetchedMany($entity);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_locates_a_resource_not_like_a_given_id(string $resource)
    {
        $entity = FactoryHelpers::factory($resource)->create();

        $search = substr((string) $entity->getKey(), 0, -1);

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ["[id!~{$search}]"]])
            ->assertOk()
            ->assertFetchedNone();

        $this
            ->withResourceType($resource)
            ->doSearch(['filter' => ['[id!~NODIFI]']])
            ->assertOk()
            ->assertFetchedMany($entity);
    }
}

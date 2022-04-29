<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class FlexResourceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    protected User $actor;

    abstract public function actor(): User;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Passport::actingAs($this->actor());
    }

    /**
     * @test
     * @dataProvider flexResourceProvider
     */
    public function can_list_a_resource(string $resourceType)
    {
        $resource = FactoryHelpers::factory($resourceType)->create();

        $this
            ->withResourceType($resourceType)
            ->doSearch([])
            ->assertOk()
            ->assertFetchedMany($resource);
    }

    /**
     * @test
     * @dataProvider flexResourceProvider
     */
    public function can_read_a_resource(string $resourceType)
    {
        $resource = FactoryHelpers::factory($resourceType)->create();

        $this
            ->withResourceType($resourceType)
            ->doRead($resource->getKey())
            ->assertOk()
            ->assertFetchedOne($resource);
    }
}

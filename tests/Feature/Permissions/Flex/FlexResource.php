<?php

namespace Tests\Feature\Permissions\Flex;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class FlexResource extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();
        Passport::actingAs($this->actor());
    }

    abstract public function actor(): User;

    #[DataProvider('flexResourceProvider')]
    #[Test]
    public function can_list_a_resource(string $resourceType, string $model): void
    {
        $resource = $model::factory()->create();

        $this
            ->withResourceType($resourceType)
            ->doSearch([])
            ->assertFetchedMany($resource);
    }

    #[DataProvider('flexResourceProvider')]
    #[Test]
    public function can_read_a_resource(string $resourceType, string $model): void
    {
        $resource = $model::factory()->create();

        $this
            ->withResourceType($resourceType)
            ->doRead($resource->getKey())
            ->assertFetchedOne($resource);
    }
}

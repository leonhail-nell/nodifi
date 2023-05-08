<?php

namespace Tests\Feature\Permissions\Applications\Reference;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class ReferenceResource extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;
    use YieldsResources;

    abstract public function actor(): User;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->actor());
    }

    /**
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function cannot_create_a_reference_resource(string $resource): void
    {
        $this
            ->withResourceType($resource)
            ->doCreate([])
            ->assertStatus(Response::HTTP_METHOD_NOT_ALLOWED);
    }

    /**
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function can_read_a_reference_resource(string $resource): void
    {
        $record = Resources::getModel($resource)->first();

        $this
            ->withResourceType($resource)
            ->doRead($record->getKey())
            ->assertFetchedOne($record);
    }

    /**
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function cannot_update_a_reference_resource(string $resource): void
    {
        $record = Resources::getModel($resource)->first();

        $this
            ->withResourceType($resource)
            ->doUpdate([
                'id' => $record->getKey(),
                'type' => $resource,
                'attributes' => [],
            ])
            ->assertStatus(Response::HTTP_METHOD_NOT_ALLOWED);
    }

    /**
     * @test
     *
     * @dataProvider famReferenceResourceProvider
     */
    public function cannot_delete_a_reference_resource(string $resource): void
    {
        $record = Resources::getModel($resource)->first();

        $this
            ->withResourceType($resource)
            ->doDelete($record->getKey())
            ->assertStatus(Response::HTTP_METHOD_NOT_ALLOWED);
    }
}

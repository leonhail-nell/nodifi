<?php

namespace Tests\Feature\Permissions\Applications\Reference;

use App\Models\Application\Assister;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

abstract class ReferenceResourceTest extends TenantedTestCase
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
    public function cannot_create_a_reference_resource(string $resource)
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
    public function can_read_a_reference_resource(string $resource)
    {
        if ($resource != 'assisters') {
            $record = FactoryHelpers::factory($resource)->create();
        } else {
            $record = Assister::slug(Arr::random(config('values.assisters')));
        }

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
    public function cannot_update_a_reference_resource(string $resource)
    {
        $record = FactoryHelpers::factory($resource)->create();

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
    public function cannot_delete_a_reference_resource(string $resource)
    {
        $record = FactoryHelpers::factory($resource)->create();

        $this
            ->withResourceType($resource)
            ->doDelete($record->getKey())
            ->assertStatus(Response::HTTP_METHOD_NOT_ALLOWED);
    }
}

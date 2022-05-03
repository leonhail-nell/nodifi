<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Http\Helpers\Boxapi\FakeBoxAppUser;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Laravel\Passport\Passport;
use Resources;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class NullFieldsTest extends TenantedTestCase
{
    use YieldsResources;
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_create_a_resource_with_all_fields_set_to_null(string $resource)
    {
        if (in_array($resource, ['boxes'])) {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        if ($resource === 'bid-lenders') {
            $attributes = $this->createBidLender($resource);
        } else {
            $this
                ->withResourceType($resource)
                ->doCreate($this->payload("fam/create-{$resource}", [
                    'attributes' => ($attributes = FactoryHelpers::apiFactory($resource, [], ['null']))->toArray(),
                    'applicationId' => FactoryHelpers::factory('applications')->create()->getKey(),
                ]))
                ->assertStatus(201);
        }

        // Box resources are created with attributes returned from an external source
        if (! in_array($resource, ['boxes'])) {
            $this->assertDatabaseHas(
                Resources::getModel($resource)->getTable(),
                FactoryHelpers::normalise($attributes)->toArray()
            );
        }
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_update_a_resource_with_all_fields_set_to_null(string $resourceType)
    {
        if (in_array($resourceType, ['boxes'])) {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        $resource = FactoryHelpers::factory($resourceType)->state('with-application')->create();
        $attributes = collect($resource->getAttributes())
            ->reject(fn ($value, $key) => str_contains($key, '_id') || in_array($key, Resources::getRelated($resourceType)))
            ->except('id', 'created_at', 'updated_at');

        $this
            ->withResourceType($resourceType)
            ->doUpdate($this->payload("fam/update-{$resourceType}", [
                'id' => $resource->getKey(),
                'attributes' => FactoryHelpers::normalise(($attributes = $attributes->map(fn () => null)), false)->toArray(),
            ]))
            ->assertOk();

        // Box resources are created with attributes returned from an external source
        if (! in_array($resourceType, ['boxes'])) {
            $this->assertDatabaseHas(
                Resources::getModel($resourceType)->getTable(),
                FactoryHelpers::normalise($attributes)->toArray()
            );
        }
    }

    protected function createBidLender(string $resource): Collection
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        /** @var \App\Models\Application\Bid $application */
        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        $this
            ->withResourceType($resource)
            ->doCreate($this->payload('fam/create-bid-lenders', [
                'applicationId' => $application->getKey(),
                'bidId' => $bid->getKey(),
                'attributes' => ($attributes = FactoryHelpers::apiFactory($resource, [], ['null']))->toArray(),
            ]))
            ->assertStatus(201);

        return $attributes;
    }
}

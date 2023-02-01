<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use App\Models\Application\Lender;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Collection;
use Laravel\Passport\Passport;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class NullFieldsTest extends TenantedTestCase
{
    use MakesJsonApiRequests;
    use YieldsResources;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutEvents();

        Passport::actingAs($this->resolveActor('admin'));
    }

    /**
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_create_a_resource_with_all_fields_set_to_null(string $resource)
    {
        if ($resource === 'bid-lenders') {
            $attributes = $this->createBidLender($resource);
        } else {
            $payload = $this->payload("fam/create-{$resource}", [
                'applicationId' => factory(Application::class)->create()->getKey(),
                'assisterId' => factory(Assister::class)->create()->getKey(),
                'lenderId' => factory(Lender::class)->create()->getKey(),
            ]);

            $payload->attributes = $attributes = collect($payload->attributes)->map(fn () => null)->asResource($resource);

            $this
                ->withResourceType($resource)
                ->doCreate($payload)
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
     *
     * @dataProvider famResourceProvider
     */
    public function can_update_a_resource_with_all_fields_set_to_null(
        string $resourceType,
        string $method,
        string $relationship,
        string $model
    ) {
        $resource = factory($model)->state('with-application')->create();
        $attributes = collect($resource->getAttributes())
            ->except('id', 'created_at', 'updated_at')
            ->asResource($resourceType);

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
        /** @var \App\Models\Application\Bid $application */
        $bid = factory(Bid::class)->state('with-application')->create();

        $application = $bid->application;

        $this
            ->withResourceType($resource)
            ->doCreate($this->payload('fam/create-bid-lenders', [
                'applicationId' => $application->getKey(),
                'bidId' => $bid->getKey(),
                'attributes' => ($attributes = collect(factory(BidLender::class)->make())
                    ->asResource($resource)
                    ->map(fn () => null)
                )->toArray(),
            ]))
            ->assertStatus(201);

        return $attributes;
    }
}

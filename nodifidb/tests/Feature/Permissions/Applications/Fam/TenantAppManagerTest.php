<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Assister;
use App\Models\Application\Lender;
use App\User;
use Tests\Concerns\FactoryHelpers;

/**
 * @group Permissions
 * @group FAM
 * @group FAM-Resource
 */
final class TenantAppManagerTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('tenant_app_manager');
    }

    /**
     * This exists only to be able to run create tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     **/
    public function can_create_a_resource(string $resource, string $relationship)
    {
        parent::can_create_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run read tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_read_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        parent::can_read_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_update_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        parent::can_update_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     *
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_delete_a_resource(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        parent::can_delete_a_resource(...func_get_args());
    }

    /**
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_read_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->state('owned')->create();

        $related = $this->attachRelationship($resource, $method, $application, $model);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey())
            ->assertFetchedOne($related);
    }

    /**
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_create_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->state('owned')->create();

        if ($resource === 'bid-lenders') {
            $this->canCreateBidLender($application);

            return;
        }

        $payload = $this->payload("fam/create-{$resource}", [
            'applicationId' => $application->getKey(),
            'assisterId' => factory(Assister::class)->create()->getKey(),
            'lenderId' => factory(Lender::class)->create()->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
        ]);

        $this
            ->withResourceType($resource)
            ->doCreate($payload)
            ->assertStatus(201);

        if ($resource === 'boxes') {
            $this->assertSame(1, $application->{$method}()->count());
        } else {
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
    public function can_update_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->state('owned')->create();

        $related = $this->attachRelationship($resource, $method, $application, $model);

        if ($resource === 'bid-lenders') {
            $this->cannotUpdateBidLender($application);

            return;
        }

        $this
            ->withResourceType($resource)
            ->doUpdate($this->payload("fam/update-{$resource}", [
                'id' => $related->getKey(),
                'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
            ]))
            ->assertOk();

        $this->assertTrue(
            $this->application->whereHas($method, function ($query) use ($related, $attributes) {
                $query->where(array_merge([
                    'id' => $related->getKey(),
                ], FactoryHelpers::normalise($attributes)->toArray()));
            })->exists()
        );
    }

    /**
     * @test
     *
     * @dataProvider famResourceProvider
     */
    public function can_delete_resources_in_a_group_they_are_not_in(
        string $resource,
        string $method,
        string $relationship,
        string $model
    ) {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->state('owned')->create();

        $related = $this->attachRelationship($resource, $method, $application, $model);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey())
            ->assertStatus(204);

        $this->assertTrue(
            $application->has($method)->doesntExist()
        );
    }
}

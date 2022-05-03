<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App;
use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Http\Helpers\Boxapi\FakeBoxAppUser;
use App\User;
use Resources;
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
     * @dataProvider famResourceProvider
     */
    public function can_read_a_resource(string $resource, string $relationship)
    {
        parent::can_read_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run update tests for this actor exclusively.
     *
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_update_a_resource(string $resource, string $relationship)
    {
        parent::can_update_a_resource(...func_get_args());
    }

    /**
     * This exists only to be able to run delete tests for this actor exclusively.
     *
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_delete_a_resource(string $resource, string $relationship)
    {
        parent::can_delete_a_resource(...func_get_args());
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_read_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey())
            ->assertFetchedOne($related);
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_create_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        if (in_array($resource, ['boxes'])) {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        if ($resource === 'bid-lenders') {
            $this->canCreateBidLender($application);

            return;
        }

        $payload = $this->payload("fam/create-{$resource}", [
            'applicationId' => $application->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
        ]);

        $this
            ->withResourceType($resource)
            ->doCreate($payload)
            ->assertStatus(201);

        if ($resource === 'boxes') {
            $this->assertSame(1, $application->{$relationship}()->count());
        } else {
            $this->assertDatabaseHas(
                Resources::getModel($resource)->getTable(),
                $this->normaliseAttributes($attributes)->toArray()
            );
        }
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_update_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        if ($resource === 'boxes') {
            App::bind(BoxAppUser::class, FakeBoxAppUser::class);
        }

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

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
            $this->application->whereHas($relationship, function ($query) use ($related, $attributes) {
                $query->where(array_merge([
                    'id' => $related->getKey(),
                ], $this->normaliseAttributes($attributes)->toArray()));
            })->exists()
        );
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function can_delete_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey())
            ->assertStatus(204);

        $this->assertTrue(
            $application->has($relationship)->doesntExist()
        );
    }
}

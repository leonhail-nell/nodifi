<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\Models\Application\Application;
use App\User;
use Tests\Concerns\FactoryHelpers;

abstract class GroupAppTest extends FamResourceTest
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->scaffoldApplication(function (Application $application, User $actor): void {
            $application->group_id = $actor->groups->first()->id;
        });       
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function cannot_read_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey())
            ->assertForbidden();
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function cannot_create_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();
        $assister = FactoryHelpers::factory('assisters')->create();
        $lender = FactoryHelpers::factory('lenders')->create();

        if ($resource === 'bid-lenders') {
            $this->cannotCreateBidLender($application);

            return;
        }

        $this
            ->withResourceType($resource)
            ->doCreate($this->payload("fam/create-{$resource}", [
                'applicationId' => $application->getKey(),
                'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
                'assisterId' => $assister->getKey(),
                'lenderId' => $lender->getKey(),
            ]))
            ->assertForbidden();

        $this->assertTrue(
            $application
                ->whereHas($relationship, fn ($q) => $q->where(FactoryHelpers::normalise($attributes)->toArray()))
                ->doesntExist()
        );
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function cannot_update_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        if ($resource === 'bid-lenders') {
            $this->cannotUpdateBidLender($application);

            return;
        }

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $related->getKey(),
            'attributes' => ($attributes = FactoryHelpers::apiFactory($resource))->toArray(),
        ]);

        $this
            ->withResourceType($resource)
            ->doUpdate($payload)
            ->assertForbidden();

        $this->assertTrue(
            $application->whereHas($relationship, function ($query) use ($related, $attributes) {
                $query->where(array_merge([
                    'id' => $related->getKey(),
                ], FactoryHelpers::normalise($attributes)->toArray()));
            })->doesntExist()
        );
    }

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function cannot_delete_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey())
            ->assertForbidden();

        $this->assertTrue(
            $application->has($relationship)->exists()
        );
    }
}

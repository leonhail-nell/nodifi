<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;
use Tests\Concerns\FactoryHelpers;

class GroupAppSupportTest extends FamResourceTest
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->application = FactoryHelpers::factory('applications')->create([
            'group_id' => $this->actor->groups->first()->id,
        ]);
    }

    public function actor(): User
    {
        return $this->resolveActor('group_app_support');
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function cannot_read_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doRead($related->getKey(), [], $this->authenticateAsActor())
            ->assertForbidden();
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function cannot_create_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $payload = $this->payload("fam/create-{$resource}", [
            'applicationId' => $application->getKey(),
        ]);

        if (empty($payload)) {
            $this->markTestIncomplete("Ensure that the fam/create-{$resource} resource payload exists");
        }

        $this
            ->withResourceType($resource)
            ->doCreate($payload, [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            $application->has($relationship)->doesntExist()
        );
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function cannot_update_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $payload = $this->payload("fam/update-{$resource}", [
            'id' => $related->getKey(),
        ]);

        if (empty($payload)) {
            $this->markTestIncomplete("Ensure that the fam/update-{$resource} resource payload exists");
        }

        $this
            ->withResourceType($resource)
            ->doUpdate($payload, [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            $this->application->whereHas($relationship, function ($query) use ($related, $payload) {
                $query->where(array_merge([
                    'id' => $related->getKey(),
                ], $this->normaliseAttributes(data_get($payload, 'attributes'))));
            })->doesntExist()
        );
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function cannot_delete_resources_in_a_group_they_are_not_in(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey(), [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            $application->has($relationship)->exists()
        );
    }
}

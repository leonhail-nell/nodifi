<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;
use Tests\Concerns\FactoryHelpers;

final class RegisteredUserTest extends FamResourceTest
{
    public function actor(): User
    {
        return $this->resolveActor('user');
    }

    /**
     * @test
     * @dataProvider resources
     */
    public function cannot_read_another_users_resource(string $resource, string $relationship)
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
    public function cannot_update_another_users_resources(string $resource, string $relationship)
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
    public function cannot_delete_another_users_resources(string $resource, string $relationship)
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $related = $this->attachRelationship($resource, $relationship, $application);

        $this
            ->withResourceType($resource)
            ->doDelete($related->getKey(), [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            $application->{$relationship}()->exists()
        );
    }
}

<?php

namespace Tests\Feature\Permissions\Applications\Fam;

use App\User;
use Tests\Concerns\FactoryHelpers;

class RegisteredUserTest extends FamResourceTest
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
}

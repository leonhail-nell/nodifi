<?php

namespace Tests\Feature\Permissions\Applications;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Permissions
 */
class RegisteredTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('user');
    }

    /** @test */
    public function can_create_a_new_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);

        $this->assertSame(1, $this->actor->applications()->count());
    }

    /** @test */
    public function can_read_an_application()
    {
        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $this->actor->getKey(),
            ])
        );

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAsActor())
            ->assertOk()
            ->assertFetchedOne($application);
    }

    /** @test */
    public function can_update_an_application()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $this->actor->getKey(),
            ])
        );

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAsActor())
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function cannot_delete_an_application()
    {
        /** @var \App\Models\Application $application */
        $application = $this->actor->applications()->save(
            FactoryHelpers::factory('applications')->make([
                'owner_user_id' => $this->actor->id,
            ])
        );

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')::where('id', $application->getKey())->exists()
        );
    }

    /** @test */
    public function cannot_read_an_application_belonging_to_somebody_else()
    {
        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAsActor())
            ->assertForbidden();
    }

    /** @test */
    public function cannot_update_an_application_belonging_to_somebody_else()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->doesntExist()
        );
    }

    /** @test */
    public function cannot_delete_an_application_belonging_to_somebody_else()
    {
        /** @var \App\Models\Application $application */
        $application = FactoryHelpers::factory('applications')->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAsActor())
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')::where('id', $application->getKey())->exists()
        );
    }
}

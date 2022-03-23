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
class GroupAppManagerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('group_app_manager');
    }

    /** @test */
    public function can_create_a_guest_application_in_their_own_group()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(201);

        $this->assertSame(1, Resources::getModel('applications')->count());
    }

    /** @test */
    public function can_read_a_guest_application_in_their_own_group()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAsActor())
            ->assertFetchedOne($application)
            ->assertOk();
    }

    /** @test */
    public function can_update_a_guest_application_in_their_own_group()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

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
    public function can_delete_a_guest_application_in_their_own_group()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAsActor())
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }

    /** @test */
    public function cannot_create_a_guest_application_in_a_group_they_are_not_in()
    {
        /** @var \App\Models\Application\Group $group */
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(422);
    }

    /** @test */
    public function cannot_read_a_guest_application_in_a_group_they_are_not_in()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAsActor())
            ->assertStatus(400);
    }

    /** @test */
    public function can_read_a_guest_application_in_a_group_they_are_not_in_with_the_guid()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAsActor())
            ->assertStatus(200);
    }

    /** @test */
    public function cannot_update_a_guest_application_in_a_group_they_are_not_in()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAsActor())
            ->assertStatus(400);
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_a_group_they_are_not_in()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAsActor())
            ->assertStatus(400);
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_a_group_they_are_not_in_with_the_guid()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAsActor())
            ->assertForbidden();
    }
}

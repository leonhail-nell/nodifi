<?php

namespace Tests\Feature\Permissions;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class GroupAppManagerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /** @test */
    public function can_create_a_guest_application_in_their_own_group()
    {
        $actor = $this->resolveActor('group_app_manager');

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $actor->groups->first()->id,
            ]), [], $this->authenticateAs($actor))
            ->assertStatus(201);

        $this->assertSame(1, Resources::getModel('applications')->count());
    }

    /** @test */
    public function can_read_a_guest_application_in_their_own_group()
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($actor))
            ->assertFetchedOne($application)
            ->assertOk();
    }

    /** @test */
    public function can_update_a_guest_application_in_their_own_group()
    {
        $actor = $this->resolveActor('group_app_manager');

        $person = FactoryHelpers::factory('people')->create();
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAs($actor))
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function can_delete_a_guest_application_in_their_own_group()
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($actor))
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }

    /** @test */
    public function cannot_create_a_guest_application_in_a_group_they_are_not_in()
    {
        $actor = $this->resolveActor('group_app_manager');
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]), [], $this->authenticateAs($actor))
            ->assertStatus(422);
    }

    /** @test */
    public function cannot_read_a_guest_application_in_a_group_they_are_not_in()
    {
        $actor = $this->resolveActor('group_app_manager');
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($actor))
            ->assertStatus(400);
    }

    /** @test */
    public function can_read_a_guest_application_in_a_group_they_are_not_in_with_the_guid()
    {
        $actor = $this->resolveActor('group_app_manager');
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAs($actor))
            ->assertStatus(200);
    }

    /** @test */
    public function cannot_update_a_guest_application_in_a_group_they_are_not_in()
    {
        $actor = $this->resolveActor('group_app_manager');

        $person = FactoryHelpers::factory('people')->create();
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAs($actor))
            ->assertStatus(400);
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_a_group_they_are_not_in()
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($actor))
            ->assertStatus(400);
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_a_group_they_are_not_in_with_the_guid()
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAs($actor))
            ->assertForbidden();
    }
}

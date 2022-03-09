<?php

namespace Tests\Feature\Permissions;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class TenantAppManagerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('tenant_app_manager')->load('groups');
    }

    /** @test */
    public function can_read_a_guest_application_for_a_group_they_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $this->actor->groups->first()->id,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($this->actor))
            ->assertOk();
    }

    /** @test */
    public function can_update_a_guest_application_for_a_group_they_belong_to()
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
            ]), [], $this->authenticateAs($this->actor))
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function can_delete_a_guest_application_for_a_group_they_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($this->actor))
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }

    /** @test */
    public function can_create_a_guest_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Group $group */
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]), [], $this->authenticateAs($this->actor))
            ->assertStatus(201);
    }

    /** @test */
    public function can_read_a_guest_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($this->actor))
            ->assertFetchedOne($application)
            ->assertOk();
    }

    /** @test */
    public function can_update_a_guest_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAs($this->actor))
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function can_delete_a_guest_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($this->actor))
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }

    /** @test */
    public function can_create_an_application_for_a_group_they_belong_to()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]), [], $this->authenticateAs($this->actor))
            ->assertStatus(201);

        $this->assertSame(1, Resources::getModel('applications')->count());
    }

    /** @test */
    public function can_read_an_application_for_a_group_they_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => $this->actor->groups->first()->id,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($this->actor))
            ->assertOk();
    }

    /** @test */
    public function can_update_an_application_for_a_group_they_belong_to()
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAs($this->actor))
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function can_delete_an_application_for_a_group_they_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($this->actor))
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }

    /** @test */
    public function can_create_an_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Group $group */
        $group = FactoryHelpers::factory('groups')->state('can-own-applications')->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]), [], $this->authenticateAs($this->actor))
            ->assertStatus(201);
    }

    /** @test */
    public function can_read_an_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups')->state('can-own-applications'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($this->actor))
            ->assertFetchedOne($application)
            ->assertOk();
    }

    /** @test */
    public function can_update_an_application_for_a_group_they_do_not_belong_to()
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
            ]), [], $this->authenticateAs($this->actor))
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function can_delete_an_application_for_a_group_they_do_not_belong_to()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($this->actor))
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }
}

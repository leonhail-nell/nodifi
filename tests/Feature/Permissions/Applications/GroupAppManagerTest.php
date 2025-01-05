<?php

namespace Tests\Feature\Permissions\Applications;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Bus;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Permissions
 */
class GroupAppManagerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs(
            $this->actor = $this->resolveActor('group_app_manager')
        );
    }

    /** @test */
    public function can_create_a_guest_application_in_their_own_group(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]))
            ->assertStatus(201);

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertNull(Application::value('target'));
    }

    /** @test */
    public function can_read_a_guest_application_in_their_own_group(): void
    {
        $application = Application::factory()->guest()->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    /** @test */
    public function can_read_another_users_application_in_their_own_group(): void
    {
        $application = Application::factory()->owned()->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    /** @test */
    public function can_update_a_guest_application_in_their_own_group(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create([
            'group_id' => $this->actor->groups()->value('id'),
            'target' => null,
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertOk();

        tap($application->fresh(), function (Application $application) use ($person) {
            $this->assertNull($application->target);
            $this->assertTrue($application->people->contains('id', $person->id));
        });
    }

    /** @test */
    public function can_update_another_users_application_in_their_own_group(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => $this->actor->groups()->value('id'),
            'target' => null,
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertOk();

        tap($application->fresh(), function (Application $application) use ($person) {
            $this->assertNull($application->target);
            $this->assertTrue($application->people->contains('id', $person->id));
        });
    }

    /** @test */
    public function can_delete_a_guest_application_in_their_own_group(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }

    /** @test */
    public function can_delete_another_users_application_in_their_own_group(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => $this->actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }

    /** @test */
    public function cannot_create_a_guest_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]))
            ->assertStatus(422);
    }

    /** @test */
    public function cannot_create_another_users_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        /** @var \App\User $user */
        $user = User::factory()->active()->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
                'owner' => $user->id,
            ]))
            ->assertStatus(422);
    }

    /** @test */
    public function cannot_read_a_guest_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertBadRequest();
    }

    /** @test */
    public function cannot_read_another_users_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertForbidden();
    }

    /** @test */
    public function can_read_a_guest_application_in_a_group_they_are_not_in_with_the_guid(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ])
            ->assertStatus(200);
    }

    /** @test */
    public function cannot_read_another_users_application_in_a_group_they_are_not_in_with_the_guid(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ])
            ->assertForbidden();
    }

    /** @test */
    public function cannot_update_a_guest_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertBadRequest();
    }

    /** @test */
    public function cannot_update_another_users_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertForbidden();
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertBadRequest();
    }

    /** @test */
    public function cannot_delete_another_users_application_in_a_group_they_are_not_in(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertForbidden();
    }

    /** @test */
    public function cannot_delete_a_guest_application_in_a_group_they_are_not_in_with_the_guid(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ])
            ->assertForbidden();
    }

    /** @test */
    public function cannot_delete_another_users_application_in_a_group_they_are_not_in_with_the_guid(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->owned()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ])
            ->assertForbidden();
    }
}

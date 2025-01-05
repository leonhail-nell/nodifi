<?php

namespace Tests\Feature\Permissions;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Bus;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class GuestApplicationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    // Guest user

    /** @test */
    public function it_allows_a_guest_to_create_their_guest_application(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => Group::value('id'),
            ]), [], $this->authenticateAsGuest())
            ->assertStatus(201);

        $this->assertDatabaseCount(Application::class, 1);
    }

    /** @test */
    public function it_allows_a_guest_to_read_their_guest_application(): void
    {
        $application = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertFetchedOne($application);
    }

    /** @test */
    public function it_allows_a_guest_to_update_their_guest_application(): void
    {
        $application = Application::factory()->guest()->create();
        $person = Person::factory()->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_their_guest_application(): void
    {
        $application = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertDatabaseHas(Application::class, [
            'id' => $application->id,
        ]);
    }

    /** @test */
    public function it_disallows_a_guest_to_read_another_guests_application(): void
    {
        $mine = Application::factory()->guest()->create();
        $theirs = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doRead($theirs->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();
    }

    /** @test */
    public function it_disallows_a_guest_to_update_another_guests_application(): void
    {
        $mine = Application::factory()->guest()->create();
        $theirs = Application::factory()->guest()->create();

        $person = Person::factory()->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $theirs->id,
                'personId' => $person->id,
            ]), [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertTrue(
            $theirs->whereHas('people', fn ($q) => $q->where('id', $person->id))->doesntExist()
        );
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_another_guests_application(): void
    {
        $mine = Application::factory()->guest()->create();
        $theirs = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($theirs->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertDatabaseHas(Application::class, [
            'id' => $theirs->id,
        ]);
    }

    // Group app manager

    /** @test */
    public function it_allows_a_group_app_manager_to_create_a_guest_application_in_their_own_group(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        $actor = $this->resolveActor('group_app_manager');

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $actor->groups->first()->id,
            ]), [], $this->authenticateAs($actor))
            ->assertStatus(201);

        $this->assertDatabaseCount(Application::class, 1);
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_read_a_guest_application_in_their_own_group(): void
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = Application::factory()->guest()->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($actor))
            ->assertFetchedOne($application);
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_update_a_guest_application_in_their_own_group(): void
    {
        $actor = $this->resolveActor('group_app_manager');

        $person = Person::factory()->create();
        $application = Application::factory()->guest()->create([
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
    public function it_allows_a_group_app_manager_to_delete_a_guest_application_in_their_own_group(): void
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = Application::factory()->guest()->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($actor))
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_create_a_guest_application_in_a_group_they_are_not_in(): void
    {
        Bus::fake([
            CreateFoldersForApplication::class,
        ]);

        $actor = $this->resolveActor('group_app_manager');
        $group = Group::factory()->canOwnApplications()->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]), [], $this->authenticateAs($actor))
            ->assertStatus(422);
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_read_a_guest_application_in_a_group_they_are_not_in(): void
    {
        $actor = $this->resolveActor('group_app_manager');
        $application = Application::factory()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], $this->authenticateAs($actor))
            ->assertBadRequest();
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_read_a_guest_application_in_a_group_they_are_not_in_with_the_guid(): void
    {
        $actor = $this->resolveActor('group_app_manager');
        $application = Application::factory()->create([
            'group_id' => Group::factory()->canOwnApplications(),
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
    public function it_disallows_a_group_app_manager_to_update_a_guest_application_in_a_group_they_are_not_in(): void
    {
        $actor = $this->resolveActor('group_app_manager');

        $person = Person::factory()->create();
        $application = Application::factory()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]), [], $this->authenticateAs($actor))
            ->assertBadRequest();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_delete_a_guest_application_in_a_group_they_are_not_in(): void
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = Application::factory()->create([
            'group_id' => Group::factory(),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [], $this->authenticateAs($actor))
            ->assertBadRequest();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_delete_a_guest_application_in_a_group_they_are_not_in_with_the_guid(): void
    {
        $actor = $this->resolveActor('group_app_manager');

        $application = Application::factory()->create([
            'group_id' => Group::factory(),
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

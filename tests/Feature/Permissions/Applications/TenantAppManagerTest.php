<?php

namespace Tests\Feature\Permissions\Applications;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

#[Attributes\Group('Permissions')]
class TenantAppManagerTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs(
            $this->actor = $this->resolveActor('tenant_app_manager')->load('groups')
        );
    }

    #[Attributes\Test]
    public function can_read_a_guest_application_for_a_group_they_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create([
            'group_id' => $this->actor->groups->first()->id,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertOk();
    }

    #[Attributes\Test]
    public function can_update_a_guest_application_for_a_group_they_belong_to(): void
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

    #[Attributes\Test]
    public function can_delete_a_guest_application_for_a_group_they_belong_to(): void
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

    #[Attributes\Test]
    public function can_create_a_guest_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]))
            ->assertStatus(201);

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertNull(Application::value('target'));
    }

    #[Attributes\Test]
    public function can_read_a_guest_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    #[Attributes\Test]
    public function can_update_a_guest_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create([
            'group_id' => Group::factory(),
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

    #[Attributes\Test]
    public function can_delete_a_guest_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }

    #[Attributes\Test]
    public function can_create_an_application_for_a_group_they_belong_to(): void
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $this->actor->groups->first()->id,
            ]))
            ->assertStatus(201);

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertNull(Application::value('target'));
    }

    #[Attributes\Test]
    public function can_read_an_application_for_a_group_they_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => $this->actor->groups->first()->id,
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertOk();
    }

    #[Attributes\Test]
    public function can_update_an_application_for_a_group_they_belong_to(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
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

    #[Attributes\Test]
    public function can_delete_an_application_for_a_group_they_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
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

    #[Attributes\Test]
    public function can_create_an_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Group $group */
        $group = Group::factory()->canOwnApplications()->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]))
            ->assertStatus(201);

        $this->assertDatabaseCount(Application::class, 1);
        $this->assertNull(Application::value('target'));
    }

    #[Attributes\Test]
    public function can_read_an_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory()->canOwnApplications(),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application);
    }

    #[Attributes\Test]
    public function can_update_an_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create([
            'group_id' => Group::factory(),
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

    #[Attributes\Test]
    public function can_delete_an_application_for_a_group_they_do_not_belong_to(): void
    {
        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertDatabaseMissing(Application::class, [
            'id' => $application->id,
        ]);
    }
}

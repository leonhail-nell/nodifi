<?php

namespace Tests\Feature\Permissions\Applications;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Bus;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Permissions
 */
class GuestTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /** @test */
    public function can_create_a_guest_application(): void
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
        $this->assertNull(Application::value('target'));
    }

    /** @test */
    public function can_read_a_guest_application_with_guid(): void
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
    public function can_update_a_guest_application_with_guid(): void
    {
        $application = Application::factory()->guest()->create([
            'target' => null,
        ]);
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

        tap($application->fresh(), function (Application $application) use ($person) {
            $this->assertNull($application->target);
            $this->assertTrue($application->people->contains('id', $person->id));
        });
    }

    /** @test */
    public function cannot_delete_a_guest_application(): void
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
    public function cannot_read_another_guests_application(): void
    {
        $mine = Application::factory()->guest()->create();
        $as = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doRead($as->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();
    }

    /** @test */
    public function cannot_update_another_guests_application(): void
    {
        $mine = Application::factory()->guest()->create();
        $as = Application::factory()->guest()->create();

        $person = Person::factory()->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $as->id,
                'personId' => $person->id,
            ]), [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertTrue(
            $as->whereHas('people', fn ($q) => $q->where('id', $person->id))->doesntExist()
        );
    }

    /** @test */
    public function cannot_delete_another_guests_application(): void
    {
        $mine = Application::factory()->guest()->create();
        $as = Application::factory()->guest()->create();

        $this
            ->withResourceType('applications')
            ->doDelete($as->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertDatabaseHas(Application::class, [
            'id' => $as->id,
        ]);
    }
}

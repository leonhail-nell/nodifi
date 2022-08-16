<?php

namespace Tests\Feature\Permissions\Applications;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Permissions
 */
class GuestTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /** @test */
    public function can_create_a_guest_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => Resources::getModel('groups')->value('id'),
            ]), [], $this->authenticateAsGuest())
            ->assertStatus(201);

        $this->assertSame(1, Resources::getModel('applications')->count());
        $this->assertNull(Resources::getModel('applications')->value('target'));
    }

    /** @test */
    public function can_read_a_guest_application_with_guid()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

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
    public function can_update_a_guest_application_with_guid()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'target' => null,
        ]);
        $person = FactoryHelpers::factory('people')->create();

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
    public function cannot_delete_a_guest_application()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->exists()
        );
    }

    /** @test */
    public function cannot_read_another_guests_application()
    {
        $mine = FactoryHelpers::factory('applications')->state('guest')->create();
        $as = FactoryHelpers::factory('applications')->state('guest')->create();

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
    public function cannot_update_another_guests_application()
    {
        $mine = FactoryHelpers::factory('applications')->state('guest')->create();
        $as = FactoryHelpers::factory('applications')->state('guest')->create();

        $person = factory(Resources::getClass('people'))->create();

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
    public function cannot_delete_another_guests_application()
    {
        $mine = FactoryHelpers::factory('applications')->state('guest')->create();
        $as = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($as->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], $this->authenticateAsGuest())
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $as->id)->exists()
        );
    }
}

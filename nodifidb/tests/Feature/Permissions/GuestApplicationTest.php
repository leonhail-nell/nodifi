<?php

namespace Tests\Feature\Permissions;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class GuestApplicationTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    // Guest user

    /** @test */
    public function it_allows_a_guest_to_create_their_guest_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => Resources::getModel('groups')->value('id'),
            ]), [], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertStatus(201);

        $this->assertSame(1, Resources::getModel('applications')->count());
    }

    /** @test */
    public function it_allows_a_guest_to_read_their_guest_application()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertFetchedOne($application)
            ->assertOk();
    }

    /** @test */
    public function it_allows_a_guest_to_update_their_guest_application()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create();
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
            ], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_their_guest_application()
    {
        $application = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->exists()
        );
    }

    /** @test */
    public function it_disallows_a_guest_to_read_another_guests_application()
    {
        $mine = FactoryHelpers::factory('applications')->state('guest')->create();
        $theirs = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($theirs->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_disallows_a_guest_to_update_another_guests_application()
    {
        $mine = FactoryHelpers::factory('applications')->state('guest')->create();
        $theirs = FactoryHelpers::factory('applications')->state('guest')->create();

        $person = factory(Resources::getClass('people'))->create();

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $theirs->id,
                'personId' => $person->id,
            ]), [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertForbidden();

        $this->assertTrue(
            $theirs->whereHas('people', fn ($q) => $q->where('id', $person->id))->doesntExist()
        );
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_another_guests_application()
    {
        $mine = FactoryHelpers::factory('applications')->state('guest')->create();
        $theirs = FactoryHelpers::factory('applications')->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($theirs->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->authenticateAsGuest()}",
            ])
            ->assertForbidden();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $theirs->id)->exists()
        );
    }

    // Group app manager

    /** @test */
    public function it_allows_a_group_app_manager_to_create_a_guest_application_in_their_own_group()
    {
        Passport::actingAs($actor = $this->getGroupAppManager());

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $actor->groups->first()->id,
            ]))
            ->assertStatus(201);

        $this->assertSame(1, Resources::getModel('applications')->count());
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_read_a_guest_application_in_their_own_group()
    {
        Passport::actingAs($actor = $this->getGroupAppManager());

        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertFetchedOne($application)
            ->assertOk();
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_update_a_guest_application_in_their_own_group()
    {
        Passport::actingAs($actor = $this->getGroupAppManager());

        $person = FactoryHelpers::factory('people')->create();
        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_delete_a_guest_application_in_their_own_group()
    {
        Passport::actingAs($actor = $this->getGroupAppManager());

        $application = FactoryHelpers::factory('applications')->state('guest')->create([
            'group_id' => $actor->groups()->value('id'),
        ]);

        $this
            ->withResourceType('applications')
            ->doDelete($application->id)
            ->assertNoContent();

        $this->assertTrue(
            Resources::getModel('applications')->where('id', $application->id)->doesntExist()
        );
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_create_a_guest_application_in_a_group_they_are_not_in()
    {
        $this->markTestIncomplete('Need to clarify permissions for this scenario.');

        Passport::actingAs($this->getGroupAppManager());

        $group = FactoryHelpers::factory('groups')->create();

        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => $group->id,
            ]))
            ->assertForbidden();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_read_a_guest_application_in_a_group_they_are_not_in()
    {
        $this->markTestIncomplete('Need to clarify permissions for this scenario.');

        Passport::actingAs($this->getGroupAppManager());

        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doRead($application->id)
            ->assertStatus(403);
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_update_a_guest_application_in_a_group_they_are_not_in()
    {
        $this->markTestIncomplete('Need to clarify permissions for this scenario.');

        Passport::actingAs($this->getGroupAppManager());

        $person = FactoryHelpers::factory('people')->create();
        $application = FactoryHelpers::factory('applications')->create([
            'group_id' => FactoryHelpers::factory('groups'),
        ]);

        $this
            ->withResourceType('applications')
            ->doUpdate($this->payload('update-application', [
                'applicationId' => $application->id,
                'personId' => $person->id,
            ]))
            ->assertStatus(403);
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_delete_a_guest_application_in_a_group_they_are_not_in()
    {
        $this->markTestIncomplete();
    }

    // Group app support

    /** @test */
    public function it_allows_a_group_app_support_user_to_create_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_group_app_support_user_to_read_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_group_app_support_user_to_update_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_support_user_to_delete_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_support_user_to_create_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_support_user_to_read_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_support_user_to_update_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_support_user_to_delete_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    // Tenant app manager

    /** @test */
    public function it_allows_a_tenant_app_manager_to_create_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_tenant_app_manager_to_read_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_tenant_app_manager_to_update_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_tenant_app_manager_to_delete_a_guest_application_for_a_group_they_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_tenant_app_manager_to_create_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_tenant_app_manager_to_read_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_tenant_app_manager_to_update_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_tenant_app_manager_to_delete_a_guest_application_for_a_group_they_do_not_own()
    {
        $this->markTestIncomplete();
    }

    // Admin

    /** @test */
    public function it_allows_an_admin_to_create_a_guest_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_an_admin_to_read_a_guest_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_an_admin_to_update_a_guest_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_an_admin_to_delete_a_guest_application()
    {
        $this->markTestIncomplete();
    }
}

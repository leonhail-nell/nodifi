<?php

namespace Tests\Feature\Permissions;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\CreatesGuestTokens;
use Tests\TenantedTestCase;

class GuestApplicationTest extends TenantedTestCase
{
    use CreatesGuestTokens;
    use MakesJsonApiRequests;

    // Guest user

    /** @test */
    public function it_allows_a_guest_to_create_their_guest_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate($this->payload('create-application', [
                'group' => (string) Resources::getModel('groups')->value('id'),
            ]), [], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertStatusCode(201);
    }

    /** @test */
    public function it_allows_a_guest_to_read_their_guest_application()
    {
        $application = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertOk();
    }

    /** @test */
    public function it_allows_a_guest_to_update_their_guest_application()
    {
        $application = factory(Resources::getClass('applications'))->state('guest')->create();
        $person = factory(Resources::getClass('people'))->create();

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
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertOk();

        $this->assertTrue(
            $application->whereHas('people', fn ($q) => $q->where('id', $person->id))->exists()
        );
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_their_guest_application()
    {
        $application = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_disallows_a_guest_to_read_another_guests_application()
    {
        $mine = factory(Resources::getClass('applications'))->state('guest')->create();
        $theirs = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($theirs->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_disallows_a_guest_to_update_another_guests_application()
    {
        $mine = factory(Resources::getClass('applications'))->state('guest')->create();
        $theirs = factory(Resources::getClass('applications'))->state('guest')->create();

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
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_another_guests_application()
    {
        $mine = factory(Resources::getClass('applications'))->state('guest')->create();
        $theirs = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doDelete($theirs->id, [
                'key' => [
                    'guid' => $mine->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertForbidden();
    }

    // Group app manager

    /** @test */
    public function it_allows_a_group_app_manager_to_create_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_read_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_update_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_group_app_manager_to_delete_a_guest_application_in_their_own_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_create_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_read_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_update_a_guest_application_in_another_group()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_group_app_manager_to_delete_a_guest_application_in_another_group()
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

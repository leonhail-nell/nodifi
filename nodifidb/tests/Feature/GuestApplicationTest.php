<?php

namespace Tests\Feature;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\TenantedTestCase;

class GuestApplicationTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    // Guest user

    /** @test */
    public function it_allows_a_guest_to_create_their_own_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_guest_to_read_their_own_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_allows_a_guest_to_update_their_own_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_their_own_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_guest_to_read_another_guests_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_guest_to_update_another_guests_application()
    {
        $this->markTestIncomplete();
    }

    /** @test */
    public function it_disallows_a_guest_to_delete_another_guests_application()
    {
        $this->markTestIncomplete();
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

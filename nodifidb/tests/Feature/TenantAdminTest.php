<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Stancl\Tenancy\Exceptions\DomainsOccupiedByOtherTenantException;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedException;
use Stancl\Tenancy\Tenant;
use Tests\TestCase;

class TenantAdminTest extends TestCase
{
    use DatabaseMigrations;

    /** @test */
    public function it_can_create_a_new_tenant()
    {
        $this->actingAs($this->centralUser());

        $this->get('/tenant-admin')->assertOk();

        $this
            ->post('/tenant-admin/add', [
                'tenant_name' => 'testing',
            ])
            ->assertRedirect('/tenant-admin');

        $this->assertInstanceOf(
            Tenant::class,
            tenancy()->findByDomain('testing.localhost')
        );
    }

    /** @test */
    public function it_cannot_create_a_tenant_with_a_duplicate_domain()
    {
        tenancy()->create('testing.localhost');

        $this->expectException(DomainsOccupiedByOtherTenantException::class);

        $this
            ->withoutExceptionHandling()
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/add', [
                'tenant_name' => 'testing',
            ])
            ->assertStatus(500);
    }

    /** @test */
    public function it_disallows_access_from_unauthorised_domains()
    {
        config(['tenancy.exempt_domains' => []]);

        $this->expectException(TenantCouldNotBeIdentifiedException::class);

        $this
            ->withoutExceptionHandling()
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/add', [
                'tenant_name' => 'testing',
            ])
            ->assertStatus(500);
    }

    /** @test */
    public function it_does_not_reveal_destructive_actions_on_production()
    {
        // This test is meant to verify that things don't appear when we are in production
        // but there does not appear to be a good way to mock the environment for views.
        $this->markTestSkipped('Requires environment mocking');

        tenancy()->create('thisisatest.localhost');

        $this
            ->actingAs($this->centralUser())
            ->get('/tenant-admin')
            ->assertSeeText('thisisatest')
            ->assertDontSee('Irreversible Actions')
            ->assertDontSeeText('Refresh')
            ->assertDontSeeText('Delete');
    }

    /** @test */
    public function it_strips_the_domain_from_the_display_name()
    {
        tenancy()->create('somekindoftest.localhost');

        $this
            ->actingAs($this->centralUser())
            ->get('/tenant-admin')
            ->assertSeeText('somekindoftest')
            ->assertDontSeeText('somekindoftest.localhost');
    }

    /** @test */
    public function it_strips_the_domain_when_adding_a_new_tenant()
    {
        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/add', [
                'tenant_name' => 'anothertest.localhost',
            ])
            ->assertRedirect('/tenant-admin');

        $this->assertInstanceOf(
            Tenant::class,
            tenancy()->findByDomain('anothertest.localhost')
        );
    }

    /** @test */
    public function it_migrates_a_new_tenant_database()
    {
        $tenant = tenancy()->create('testmigrate');

        $this
            ->actingAs($user = $this->centralUser())
            ->post('/tenant-admin/migrate', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertRedirect('/tenant-admin');

        // Run a query against the migrated tenant database to ensure it was created,
        // that the central user exists where it should and not where it shouldn't.
        $this->assertTrue(User::where('id', $user->id)->exists());
        $this->assertTrue($tenant->run(fn () => User::where('id', $user->id)->doesntExist()));
    }
}

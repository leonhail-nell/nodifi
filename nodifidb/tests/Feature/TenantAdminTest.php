<?php

namespace Tests\Feature;

use App\Http\Helpers\JsonApi\Resources;
use App\Permission;
use App\User;
use Database\Seeders\Flex\V1\Bits\BaseData;
use Database\Seeders\Tenant\TenantName\TenantNameDatabaseSeeder;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Database\Events\MigrationsStarted;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Stancl\Tenancy\Database\Models\Tenant;
use Tests\Concerns\CleansUpTenants;
use Tests\TestCase;

/**
 * @group Slow
 */
class TenantAdminTest extends TestCase
{
    use CleansUpTenants;
    use DatabaseMigrations;

    protected function tearDown(): void
    {
        $this->cleanupTenants();

        parent::tearDown();
    }

    /** @test */
    public function it_disallows_tenant_creation_in_production_without_an_authorised_user()
    {
        $this->simulateProduction();

        $this->expectException(AuthenticationException::class);

        $this
            ->withoutExceptionHandling()
            ->post('/tenant-admin/add', [
                'tenant_name' => 'testing',
            ]);

        $this->expectException(TenantCouldNotBeIdentifiedException::class);

        tenancy()->findByDomain('testing.localhost');
    }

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

        tap(tenancy()->findByDomain('testing.localhost'), function (Tenant $tenant) {
            $this->assertInstanceOf(Tenant::class, $tenant);

            $this->assertNotNull($tenant->tenant_key);
        });
    }

    /** @test */
    public function it_cannot_create_a_tenant_with_a_duplicate_domain()
    {
        tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('testing.localhost');
        });

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/add', [
                'tenant_name' => 'testing',
            ])
            ->assertSessionHasErrors('tenant_name');
    }

    /** @test */
    public function it_disallows_access_from_unauthorised_domains()
    {
        Config::set(['tenancy.central_domains' => []]);

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/add', [
                'tenant_name' => 'testing',
            ])
            ->assertNotFound();
    }

    /** @test */
    public function it_reveals_destructive_actions_in_non_production()
    {
        tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('thisisatest.localhost');
        });

        $this
            ->actingAs($this->centralUser())
            ->get('/tenant-admin')
            ->assertSeeText('thisisatest')
            ->assertSee('Irreversible Actions')
            ->assertSeeText('Refresh')
            ->assertSeeText('Delete');
    }

    /** @test */
    public function it_does_not_reveal_destructive_actions_on_production()
    {
        $this->simulateProduction();

        tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('thisisatest.localhost');
        });

        $this
            ->actingAs($this->centralUser())
            ->get('/tenant-admin')
            ->assertSeeText('thisisatest')
            ->assertDontSee('Irreversible Actions')
            ->assertDontSeeText('Refresh')
            ->assertDontSeeText('Delete');
    }

    /** @test */
    public function it_does_not_allow_deleting_tenants_in_production()
    {
        $this->simulateProduction();

        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('undeletable.localhost');
        });

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/delete', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
        ], 'central');
    }

    /** @test */
    public function it_allows_deleting_tenants_out_of_production()
    {
        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('deletable.localhost');
        });

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/delete', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertRedirect('/tenant-admin');

        $this->assertDatabaseMissing('tenants', [
            'id' => $tenant->id,
        ], 'central');
    }

    /** @test */
    public function it_disallows_refreshing_a_tenant_in_production()
    {
        Event::fake([MigrationsStarted::class, MigrationsEnded::class]);

        $this->simulateProduction();

        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('unrefreshable.localhost');
        });

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/refresh', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
        ], 'central');

        Event::assertNotDispatched(MigrationsStarted::class);
        Event::assertNotDispatched(MigrationsEnded::class);
    }

    /** @test */
    public function it_strips_the_domain_from_the_display_name()
    {
        tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('somekindoftest.localhost');
        });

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
        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('testmigrate');
        });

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

    /** @test */
    public function it_seeds_a_new_tenant()
    {
        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('testseed');
        });

        Artisan::call('tenants:migrate', [
            '--tenants' => [$tenant->id],
            '--force' => true,
        ]);

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/seed', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertRedirect('/tenant-admin');

        $this->assertNotEquals(0, $tenant->run(fn () => Permission::count()));
    }

    /** @test */
    public function it_runs_a_tenant_specific_seeder_if_it_exists()
    {
        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('tenant-name');
        });

        $artisan = Artisan::spy();

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/seed', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertRedirect('/tenant-admin');

        $artisan
            ->shouldHaveReceived('call')
            ->with('tenants:seed', [
                '--tenants' => [$tenant->id],
                '--class' => TenantNameDatabaseSeeder::class,
                '--force' => true,
            ]);
    }

    /** @test */
    public function it_can_setup_flex_for_a_tenant()
    {
        $tenant = tap(tenancy()->model()->create(), function (Tenant $tenant) {
            $tenant->addDomains('flex');
        });

        Artisan::call('tenants:migrate', [
            '--tenants' => [$tenant->id],
            '--force' => true,
        ]);

        $this
            ->actingAs($this->centralUser())
            ->post('/tenant-admin/setup-flex', [
                'tenant_uuid' => $tenant->id,
            ])
            ->assertRedirect('/tenant-admin');

        $tenant->run(function () {
            foreach (array_keys(BaseData::getConstants()) as $type) {
                $resource = Resources::getClass($type);

                $this->assertNotEquals(0, $resource::count());
            }
        });
    }
}

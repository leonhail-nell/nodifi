<?php

namespace Tests\Feature\Console;

use App\Nodifi\Encryption\Encrypter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Models\Tenant;
use Tests\TestCase;

/**
 * @group Slow
 * @group SalesforceCanvas
 */
class SetSalesforceSecretTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'tenancy.create_database' => true,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);

        $this->tenant = tenancy()->model()->create([
            'name' => 'Tenant Secret',
        ]);
        $this->tenant->createDomain(Str::random(10).'.nodifi.test');

        $this->beforeApplicationDestroyed(fn () => $this->tenant->delete());
    }

    protected function tearDown(): void
    {
        config([
            'tenancy.create_database' => false,
            'tenancy.delete_database_after_tenant_deletion' => false,
        ]);

        parent::tearDown();
    }

    /** @test */
    public function it_sets_a_new_salesforce_secret_for_a_tenant_without_one(): void
    {
        $this->tenant->update([
            'salesforce' => null,
        ]);

        $this
            ->artisan('tenants:set-salesforce-secret')
            ->expectsQuestion('Which tenant are you setting the SalesForce signing secret for?', $this->tenant->id)
            ->expectsQuestion('What is the organisation ID?', 'organisation-id')
            ->expectsQuestion('What is the signing secret?', 'super-secret-secret')
            ->assertExitCode(0);

        tap(tenancy()->find($this->tenant->id), function (Tenant $tenant) {
            $secret = Arr::get($tenant, 'salesforce.canvas.secret.organisation-id');

            $this->assertNotNull($secret);
            $this->assertNotSame('super-secret-secret', $secret);

            $tenant->run(
                fn () => $this->assertSame('super-secret-secret', App::make(Encrypter::class)->decrypt($secret))
            );
        });
    }

    /** @test */
    public function it_updates_an_existing_tenant_salesforce_secret(): void
    {
        $this->tenant->run(fn (Tenant $tenant) => $tenant->update([
            'salesforce' => [
                'canvas' => [
                    'secret' => [
                        'organisation-id' => App::make(Encrypter::class)->encrypt('existing-secret'),
                    ],
                ],
            ],
        ]));

        $originalSecret = Arr::get($this->tenant, 'salesforce.canvas.secret.organisation-id');

        $this
            ->artisan('tenants:set-salesforce-secret')
            ->expectsQuestion('Which tenant are you setting the SalesForce signing secret for?', $this->tenant->id)
            ->expectsQuestion('What is the organisation ID?', 'organisation-id')
            ->expectsQuestion('What is the signing secret?', 'super-secret-secret')
            ->assertExitCode(0);

        tap(tenancy()->find($this->tenant->id), function (Tenant $tenant) use ($originalSecret) {
            $secret = Arr::get($tenant, 'salesforce.canvas.secret.organisation-id');

            $this->assertNotSame($secret, $originalSecret);

            $this->assertNotSame('super-secret-secret', Arr::get($tenant, 'salesforce.canvas.secret.organisation-id'));

            $tenant->run(
                fn () => $this->assertSame('super-secret-secret', App::make(Encrypter::class)->decrypt($secret))
            );
        });
    }

    /** @test */
    public function it_can_have_multiple_organisation_secrets(): void
    {
        $this->tenant->run(fn (Tenant $tenant) => $tenant->update([
            'salesforce' => [
                'canvas' => [
                    'secret' => [
                        'organisation-id' => App::make(Encrypter::class)->encrypt('existing-secret'),
                    ],
                ],
            ],
        ]));

        $originalSecret = Arr::get($this->tenant, 'salesforce.canvas.secret.organisation-id');

        $this
            ->artisan('tenants:set-salesforce-secret')
            ->expectsQuestion('Which tenant are you setting the SalesForce signing secret for?', $this->tenant->id)
            ->expectsQuestion('What is the organisation ID?', 'another-organisation-id')
            ->expectsQuestion('What is the signing secret?', 'super-secret-secret')
            ->assertExitCode(0);

        tap(tenancy()->find($this->tenant->id), function (Tenant $tenant) use ($originalSecret) {
            $secret = Arr::get($tenant, 'salesforce.canvas.secret.organisation-id');
            $newSecret = Arr::get($tenant, 'salesforce.canvas.secret.another-organisation-id');

            // Ensure the existing encrypted secret hasn't changed
            $this->assertSame($secret, $originalSecret);

            $this->assertNotSame('existing-secret', $secret);
            $this->assertNotSame('super-secret-secret', $newSecret);

            $tenant->run(function () use ($tenant, $secret) {
                $this->assertSame('existing-secret', App::make(Encrypter::class)->decrypt($secret));
                $this->assertSame('super-secret-secret', App::make(Encrypter::class)->decrypt(Arr::get($tenant, 'salesforce.canvas.secret.another-organisation-id')));
            });
        });
    }
}

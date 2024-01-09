<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Nodifi\Encryption\Encrypter;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Models\Tenant;
use Tests\TestCase;

uses(
    TestCase::class,
    LazilyRefreshDatabase::class,
)->group('Slow', 'SalesforceCanvas');

beforeEach(function () {
    config([
        'tenancy.create_database' => true,
        'tenancy.delete_database_after_tenant_deletion' => true,
    ]);

    $this->tenant = tenancy()->model()->create([
        'name' => 'Tenant Secret',
    ]);
    $this->tenant->createDomain(Str::random(10).'.nodifi.test');

    $this->beforeApplicationDestroyed(fn () => $this->tenant->delete());
});

afterEach(function () {
    config([
        'tenancy.create_database' => false,
        'tenancy.delete_database_after_tenant_deletion' => false,
    ]);
});

it('sets a new salesforce secret for a tenant without one', function (): void {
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
});

it('updates an existing tenant salesforce secret', function (): void {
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
});

it('can have multiple organisation secrets', function (): void {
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
});

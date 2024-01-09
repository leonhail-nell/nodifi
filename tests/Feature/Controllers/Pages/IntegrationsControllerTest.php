<?php

declare(strict_types=1);

use App\Models\Application\Connector as ConnectorModel;
use App\Models\Application\ConnectorType;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    $this->resolveActor('admin')->userSetting()->update([
        'can_select_integrations' => 1,
    ]);
});

it('returns ok response', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.integrations.index'))
        ->assertOk();
});

it('returns 403 when feature flag not enabled', function () {
    $this
        ->actingAs($this->resolveActor('user_manager'))
        ->get(route('inertia.settings.integrations.index'))
        ->assertForbidden();
});

it('returns 403 on creation when feature flag not enabled', function () {
    $user = $this->resolveActor('user_manager');

    $this
        ->actingAs($user)
        ->post(route('inertia.settings.integrations.store'), [
            'connector-type' => ConnectorType::NOW_FINANCE,
            'users' => [$user->id],
            'settings' => [
                'token-key' => 'abc',
            ],
        ])
        ->assertForbidden();
});

it('returns 403 on update when feature flag not enabled', function () {
    $fields = ['owner_user_id' => $this->resolveActor('user_manager')->id];

    ConnectorModel::factory()->nowFinance()->active()->create($fields);

    $this
        ->actingAs($this->resolveActor('user_manager'))
        ->put(route('inertia.settings.integrations.update', [
            'connector' => ConnectorModel::first()->id,
            'settings' => ['token-key' => 'def'],
        ]))
        ->assertForbidden();

    expect('now-finance-factory-key')->toEqual(ConnectorModel::first()->settings->tokenKey);
});

it('returns 403 on delete when feature flag not enabled', function () {
    $fields = ['owner_user_id' => $this->resolveActor('user_manager')->id];

    ConnectorModel::factory()->nowFinance()->active()->create($fields);

    $this
        ->actingAs($this->resolveActor('user_manager'))
        ->delete(route('inertia.settings.integrations.destroy', [
            'connector' => $connectorId = ConnectorModel::first()->id,
        ]))
        ->assertForbidden();

    $this->assertNotSoftDeleted(ConnectorModel::class, ['id' => $connectorId]);
});

it('returns connector types on initial load', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.integrations.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/IntegrationsPage')
            ->has('connectorTypes')
        );
});

it('returns user connectors on initial load', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.settings.integrations.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Settings/IntegrationsPage')
            ->has('userConnectors')
        );
});

it('creates connectors with good request', function () {
    $user = $this->resolveActor('admin');

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.integrations.store'), [
            'connector-type' => ConnectorType::NOW_FINANCE,
            'users' => [$user->id],
            'settings' => [
                'token-key' => 'abc',
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->whereAll([
                'notification.type' => 'success',
                'notification.title' => 'Credentials Added.',
                'notification.message' => 'The integration credentials were successfully added.',
            ])
        );

    $this->assertDatabaseCount(ConnectorModel::class, 1);

    $this->assertDatabaseHas(ConnectorModel::class, [
        'owner_user_id' => $user->id,
        'connector_type_id' => 1,
    ]);
});

it('fails with bad request', function () {
    $user = $this->resolveActor('admin');

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.integrations.store'), [
            'connector-type' => ConnectorType::NOW_FINANCE,
            'users' => [$user->id],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->where('errors.settings', 'The settings field is required.')
        );

    $this->assertDatabaseCount(ConnectorModel::class, 0);
});

it('fails with pretty validation error', function () {
    $user = $this->resolveActor('admin');

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.integrations.store'), [
            'connector-type' => ConnectorType::NOW_FINANCE,
            'users' => [$user->id],
            'settings' => [
                'token-key' => null,
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->where('errors.token-key', 'The token key field is required.')
        );

    $this->assertDatabaseCount(ConnectorModel::class, 0);
});

it('fails with a different pretty validation error', function () {
    $user = $this->resolveActor('admin');

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.integrations.store'), [
            'connector-type' => ConnectorType::MORRIS,
            'users' => [$user->id],
            'settings' => [
                'token-key' => null,
            ],
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->where('errors.broker-name', 'The broker name field is required.')
            ->where('errors.broker-email', 'The broker email field is required.')
            ->where('errors.broker-phone', 'The broker phone field is required.')
        );

    $this->assertDatabaseCount(ConnectorModel::class, 0);
});

it('cannot create duplicate connectors for same user', function () {
    $user = $this->resolveActor('admin');

    $data = [
        'connector-type' => ConnectorType::NOW_FINANCE,
        'users' => [$user->id],
        'settings' => ['token-key' => 'abc'],
    ];

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.integrations.store'), $data);

    $this
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->post(route('inertia.settings.integrations.store'), $data)
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->where('errors.connector-type', 'User already has a connector for this connector type.')
        );

    $this->assertDatabaseCount(ConnectorModel::class, 1);
});

it('can delete connector', function () {
    $user = $this->resolveActor('admin');

    $data = [
        'connector-type' => ConnectorType::NOW_FINANCE,
        'users' => [$user->id],
        'settings' => ['token-key' => 'abc'],
    ];

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->post(route('inertia.settings.integrations.store'), $data);

    $this
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->delete(route('inertia.settings.integrations.destroy', [
            'connector' => $connectorId = ConnectorModel::first()->id,
        ]))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->whereAll([
                'notification.type' => 'success',
                'notification.title' => 'Credentials Deleted.',
                'notification.message' => 'The integration credentials were successfully deleted.',
            ])
        );

    $this->assertSoftDeleted(ConnectorModel::class, ['id' => $connectorId]);
});

it('can update connector', function () {
    $user = $this->resolveActor('admin');

    $data = [
        'connector-type' => ConnectorType::NOW_FINANCE,
        'users' => [$user->id],
        'settings' => ['token-key' => 'abc'],
    ];

    $this
        ->actingAs($this->resolveActor('admin'))
        ->from(route('inertia.settings.integrations.index'))
        ->post(route('inertia.settings.integrations.store'), $data);

    $this
        ->from(route('inertia.settings.integrations.index'))
        ->followingRedirects()
        ->put(route('inertia.settings.integrations.update', [
            'connector' => ConnectorModel::first()->id,
            'settings' => ['token-key' => 'def'],
        ]))
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->has('userConnectors')
            ->has('connectorTypes')
            ->whereAll([
                'notification.type' => 'success',
                'notification.title' => 'Credentials Updated.',
                'notification.message' => 'The integration credentials were successfully updated.',
            ])
        );

    expect(ConnectorModel::first()->settings->tokenKey)->toEqual('def');
});

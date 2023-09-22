<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use App\Models\Application\Connector as ConnectorModel;
use App\Models\Application\ConnectorType;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Integrations
 */
class IntegrationsControllerTest extends TenantedTestCase
{
    public function setUp(): void
    {
        parent::setUp();

        $this->resolveActor('admin')->userSetting()->update([
            'can_select_integrations' => 1,
        ]);
    }

    /** @test */
    public function it_returns_ok_response()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.integrations.index'))
            ->assertOk();
    }

    /** @test */
    public function it_returns_403_when_feature_flag_not_enabled()
    {
        $this
            ->actingAs($this->resolveActor('user_manager'))
            ->get(route('inertia.settings.integrations.index'))
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_403_on_creation_when_feature_flag_not_enabled()
    {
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
    }

    /** @test */
    public function it_returns_403_on_update_when_feature_flag_not_enabled()
    {
        $fields = ['owner_user_id' => $this->resolveActor('user_manager')->id];

        ConnectorModel::factory()->nowFinance()->active()->create($fields);

        $this
            ->actingAs($this->resolveActor('user_manager'))
            ->put(route('inertia.settings.integrations.update', [
                'connector' => ConnectorModel::first()->id,
                'settings' => ['token-key' => 'def'],
            ]))
            ->assertForbidden();

        $this->assertEquals(ConnectorModel::first()->settings->tokenKey, 'now-finance-factory-key');
    }

    /** @test */
    public function it_returns_403_on_delete_when_feature_flag_not_enabled()
    {
        $fields = ['owner_user_id' => $this->resolveActor('user_manager')->id];

        ConnectorModel::factory()->nowFinance()->active()->create($fields);

        $this
            ->actingAs($this->resolveActor('user_manager'))
            ->delete(route('inertia.settings.integrations.destroy', [
                'connector' => $connectorId = ConnectorModel::first()->id,
            ]))
            ->assertForbidden();

        $this->assertNotSoftDeleted(ConnectorModel::class, ['id' => $connectorId]);
    }

    /** @test */
    public function it_returns_connector_types_on_initial_load()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.integrations.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/IntegrationsPage')
                ->has('connectorTypes')
            );
    }

    /** @test */
    public function it_returns_user_connectors_on_initial_load()
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.settings.integrations.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Settings/IntegrationsPage')
                ->has('userConnectors')
            );
    }

    /** @test */
    public function it_creates_connectors_with_good_request()
    {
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
    }

    /** @test */
    public function it_fails_with_bad_request()
    {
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
    }

    /** @test */
    public function it_fails_with_pretty_validation_error()
    {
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
    }

    /** @test */
    public function it_fails_with_a_different_pretty_validation_error()
    {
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
    }

    /** @test */
    public function it_cannot_create_duplicate_connectors_for_same_user()
    {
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
    }

    /** @test */
    public function it_can_delete_connector()
    {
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
    }

    /** @test */
    public function it_can_update_connector()
    {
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

        $this->assertEquals(ConnectorModel::first()->settings->tokenKey, 'def');
    }
}

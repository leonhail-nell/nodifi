<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations;
use App\Enums\ApiGroup;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group(ApiGroup::AccountSettings->value);

use function Pest\Laravel\deleteJson;

beforeEach(function () {
    $this->resolveActor('user')->userSetting()->update([
        'can_select_integrations' => 1,
    ]);

    $this->actor = $this->resolveActor('user');

    $connectorType = ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE);
    Connector::factory()->active()->create([
        'connector_type_id' => $connectorType->id,
        'settings' => $connectorType->makeCredentials([
            'token-key' => 'abc',
        ]),
        'owner_user_id' => $this->actor->id,
    ]);
});

describe(Integrations\Controllers\DeleteUserConnectorController::class, function () {
    it('return 403 on delete when feature flag not enabled', function () {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_integrations' => 0,
        ]);

        deleteJson(
            uri: route('api.v2.account.settings.integrations.delete', [
                'connector' => Connector::first()->id,
            ]),
            headers: $this->authenticateAs($this->actor)
        )->assertForbidden();
    });

    it('can delete connector', function () {
        deleteJson(
            uri: route('api.v2.account.settings.integrations.delete', [
                'connector' => $connectorId = Connector::first()->id,
            ]),
            headers: $this->authenticateAs($this->actor)
        )->assertNoContent();

        $this->assertSoftDeleted(Connector::class, ['id' => $connectorId]);
    });

    it('cannot delete connector for user does not own', function () {
        $admin = $this->resolveActor('admin');
        $connector = Connector::first();
        $connector->owner_user_id = $admin->id;
        $connector->save();

        deleteJson(
            uri: route('api.v2.account.settings.integrations.delete', [
                'connector' => Connector::first()->id,
            ]),
            headers: $this->authenticateAs($this->actor)
        )->assertForbidden();
    });
});

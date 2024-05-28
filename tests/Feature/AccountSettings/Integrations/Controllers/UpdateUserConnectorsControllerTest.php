<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations\Controllers\UpdateUserConnectorController;
use App\Enums\ApiGroup;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group(ApiGroup::AccountSettings->value);

use function Pest\Laravel\putJson;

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

describe(UpdateUserConnectorController::class, function () {
    it('return 403 on update when feature flag not enabled', function () {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_integrations' => 0,
        ]);

        putJson(
            uri: route('api.v2.account.settings.integrations.update', [
                'connector' => Connector::first()->id,
                'settings' => ['token-key' => 'def'],
            ]),
            headers: $this->authenticateAs($this->actor)
        )->assertForbidden();
    });

    it('can update connector', function () {
        putJson(
            uri: route('api.v2.account.settings.integrations.update', [
                'connector' => Connector::first()->id,
                'settings' => ['token-key' => 'def'],
            ]),
            headers: $this->authenticateAs($this->actor)
        )->assertNoContent();

        expect(Connector::first()->settings->tokenKey)->toEqual('def');
    });

    it('cannot update connector that user does not own', function () {
        $admin = $this->resolveActor('admin');
        $connector = Connector::first();
        $connector->owner_user_id = $admin->id;
        $connector->save();

        putJson(
            uri: route('api.v2.account.settings.integrations.update', [
                'connector' => Connector::first()->id,
                'settings' => ['token-key' => 'def'],
            ]),
            headers: $this->authenticateAs($this->actor)
        )->assertForbidden();

        expect(Connector::first()->settings->tokenKey)->toEqual('abc');
    });
});

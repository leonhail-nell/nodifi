<?php

declare(strict_types=1);

use App\Enums\ConnectorTypeSlug;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = $this->resolveActor('user');

    $this->user->userSetting->update([
        'can_select_integrations' => true,
    ]);

    Passport::actingAs($this->user);
});

it('deletes a single connector', function () {
    $wisrConnector = Connector::factory()->wisr()->create([
        'owner_user_id' => $this->user->id,
    ]);

    $wisrConnectorForSomeoneElse = Connector::factory()->wisr()->create([
        'owner_user_id' => $this->resolveActor('admin')->id,
    ]);

    $financeOneConnector = Connector::factory()->financeOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    deleteJson(route('api.v2.account-settings.integrations.connector-types.destroy', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value)->id,
    ]))
        ->assertNoContent();

    expect(Connector::pluck('id')->all())->toEqualCanonicalizing([
        $wisrConnectorForSomeoneElse->id,
        $financeOneConnector->id,
    ]);
});

it('deletes connectors when there are multiple of the same type', function () {
    $wisrConnector = Connector::factory()->wisr()->create([
        'owner_user_id' => $this->user->id,
    ]);

    $anotherWisrConnector = Connector::factory()->wisr()->create([
        'owner_user_id' => $this->user->id,
    ]);

    $financeOneConnector = Connector::factory()->financeOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    deleteJson(route('api.v2.account-settings.integrations.connector-types.destroy', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value)->id,
    ]))
        ->assertNoContent();

    expect(Connector::pluck('id')->all())->toEqualCanonicalizing([
        $financeOneConnector->id,
    ]);
});

it('does not delete anything if there are no connectors for type', function () {
    $financeOneConnector = Connector::factory()->financeOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    deleteJson(route('api.v2.account-settings.integrations.connector-types.destroy', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value)->id,
    ]))
        ->assertNoContent();

    expect(Connector::pluck('id')->all())->toEqualCanonicalizing([
        $financeOneConnector->id,
    ]);
});

<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations;
use App\AccountSettings\Integrations\Data\UserConnectorsData;
use App\Enums\ApiGroup;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group(ApiGroup::AccountSettings->value);

use function Pest\Laravel\getJson;

beforeEach(function () {
    $this->resolveActor('user')->userSetting()->update([
        'can_select_integrations' => 1,
    ]);
});

describe(Integrations\Controllers\GetUserConnectorsController::class, function () {
    it('return 403 on get when feature flag not enabled', function () {
        $this->resolveActor('user')->userSetting()->update([
            'can_select_integrations' => 0,
        ]);
        $actor = $this->resolveActor('user');

        getJson(
            uri: route('api.v2.account.settings.integrations.index'),
            headers: $this->authenticateAs($actor)
        )->assertForbidden();
    });

    it('returns connector types and user connectors for authorised users', function () {
        $actor = $this->resolveActor('user');

        getJson(
            uri: route('api.v2.account.settings.integrations.index'),
            headers: $this->authenticateAs($actor)
        )
            ->assertOk()
            ->tap(
                fn (TestResponse $response) => expect($response)
                    ->toHaveDataStructure(UserConnectorsData::class)
                    ->and($response->json())
            );
    });
});

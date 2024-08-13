<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Integrations\Controllers;

use App\AccountSettings\Integrations;
use App\Enums\ApiGroup;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Lenders\Integrations\FinanceOne\Requests\GetBrokerPermissionRequest;
use App\Lenders\Integrations\Macquarie\Requests\TestAuthRequest;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group(ApiGroup::AccountSettings->value);

use function Pest\Laravel\postJson;

beforeEach(function () {
    $this->resolveActor('user')->userSetting()->update([
        'can_select_integrations' => 1,
    ]);
});

describe(Integrations\Controllers\AddUserConnectorController::class, function () {
    it('return 403 on add when feature flag not enabled', function () {
        $actor = $this->resolveActor('user');
        $actor->userSetting()->update([
            'can_select_integrations' => 0,
        ]);

        postJson(
            uri: route('api.v2.account.settings.integrations.store'),
            headers: $this->authenticateAs($actor)
        )->assertForbidden();
    });

    it('cannot add duplicate connectors', function () {
        /** @var \App\User */
        $actor = $this->resolveActor('user');
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE);

        $actor->ownedConnectors()->make([
            'settings' => $connectorType->makeCredentials([
                'token-key' => 'abc',
            ]),
        ])->type()->associate($connectorType)->save();

        postJson(
            uri: route('api.v2.account.settings.integrations.store', [
                'connector-type' => ConnectorType::NOW_FINANCE,
                'users' => [$actor->id],
                'settings' => [
                    'token-key' => 'abc',
                ],
            ]),
            headers: $this->authenticateAs($actor)
        )->assertBadRequest();

        $this->assertDatabaseCount(Connector::class, 1);

        $this->assertDatabaseHas(Connector::class, [
            'owner_user_id' => $actor->id,
            'connector_type_id' => ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE)->id,
        ]);
    });

    it('can add a connector with valid settings', function (
        string $type,
        array $settings,
    ) {
        // Some connectors will make a request to the lender for validation.
        // These requests are not required for the purposes of this test.
        Saloon::fake([
            // Finance One
            GetBrokerPermissionRequest::class => new MockResponse(body: [
                'data' => [
                    ['brokerId' => '4567'],
                ],
            ]),
            // Macquarie
            TestAuthRequest::class => new MockResponse(body: [
                'access_token' => 'testing-token',
            ]),
            '*' => new MockResponse(),
        ]);

        $actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.account.settings.integrations.store', [
                'connector-type' => $type,
                'users' => [$actor->id],
                'settings' => $settings,
            ]),
            headers: $this->authenticateAs($actor)
        )->assertNoContent();

        $this->assertDatabaseHas(Connector::class, [
            'owner_user_id' => $actor->id,
            'connector_type_id' => ConnectorType::where('slug', $type)->value('id'),
        ]);
    })->with([
        'Now Finance' => [
            ConnectorType::NOW_FINANCE,
            [
                'token-key' => 'abc',
            ],
        ],
        'Plenti - Secured' => [
            ConnectorType::PLENTI_SECURED,
            [
                'partner-id' => '1234',
                'broker-email' => 'secured.broker@secured.plenti.test',
            ],
        ],
        'Plenti - Unsecured' => [
            ConnectorType::PLENTI_UNSECURED,
            [
                'partner-id' => '1234',
                'broker-email' => 'unsecured.broker@secured.plenti.test',
            ],
        ],
        'Society One' => [
            ConnectorType::SOCIETY_ONE,
            [
                'aggregator-id' => '1234',
                'broker-id' => '5678',
                'api-key' => 'some-api-key',
            ],
        ],
        'Pepper' => [
            ConnectorType::PEPPER,
            [
                'loan-writer' => 'loan.writer@pepper.test',
                'merchant' => 'testing',
            ],
        ],
        'Morris' => [
            ConnectorType::MORRIS,
            [
                'broker-name' => 'Morris Assister Submit',
                'broker-email' => 'assister_broker+email@morris.nodifi.test',
                'broker-phone' => '0498765432',
            ],
        ],
        'Wisr' => [
            ConnectorType::WISR,
            [
                'partner-id' => '3456',
                'partner-company-id' => '9876',
            ],
        ],
        'Money Place' => [
            ConnectorType::MONEY_PLACE,
            [
                'broker-code' => 'abc123',
            ],
        ],
        'Money 3' => [
            ConnectorType::MONEY3,
            [
                'broker-id' => '1234',
                'broker-firstname' => 'Testy',
                'broker-lastname' => 'Test',
                'company-id' => '3456',
                'company-name' => 'Test Broking Emporium',
            ],
        ],
        'Finance One' => [
            ConnectorType::FINANCE_ONE,
            [
                'aggregator' => Aggregator::LMG->value,
                'broker-id' => '4567',
            ],
        ],
        'Macquarie' => [
            ConnectorType::MACQUARIE,
            [
                'access-token' => 'testing-token',
            ],
        ],
        'Westpac' => [
            ConnectorType::WESTPAC,
            [
                'client-id' => 'broker@westpac.test',
                'user-id' => 'broker@westpac.test',
                'client-password' => 'secret',
            ],
        ],
        'Capital' => [
            ConnectorType::CAPITAL,
            [
                'client-id' => 'broker@capital.test',
                'user-id' => 'broker@capital.test',
                'client-password' => 'secret',
            ],
        ],
    ]);

    it('cannot add connectors with invalid settings', function (string $type) {
        $actor = $this->resolveActor('user');

        postJson(
            uri: route('api.v2.account.settings.integrations.store', [
                'connector-type' => $type,
                'users' => [$actor->id],
                'settings' => [],
            ]),
            headers: $this->authenticateAs($actor)
        )->assertBadRequest();

        $this->assertDatabaseCount(Connector::class, 0);
    })->with([
        'Now Finance' => [ConnectorType::NOW_FINANCE],
        'Plenti - Secured' => [ConnectorType::PLENTI_SECURED],
        'Plenti - Unsecured' => [ConnectorType::PLENTI_UNSECURED],
        'Society One' => [ConnectorType::SOCIETY_ONE],
        'Pepper' => [ConnectorType::PEPPER],
        'Morris' => [ConnectorType::MORRIS],
        'Wisr' => [ConnectorType::WISR],
        'Money Place' => [ConnectorType::MONEY_PLACE],
        'Money 3' => [ConnectorType::MONEY3],
        'Finance One' => [ConnectorType::FINANCE_ONE],
        'Macquarie' => [ConnectorType::MACQUARIE],
        'Westpac' => [ConnectorType::WESTPAC],
        'Capital' => [ConnectorType::CAPITAL],
    ]);
});

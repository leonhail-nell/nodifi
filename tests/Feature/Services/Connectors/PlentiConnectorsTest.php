<?php

declare(strict_types=1);

namespace Tests\Feature\Services\Connectors;

use App\Lenders\Integrations\Plenti\Requests\TestPersonalCredentialsRequest;
use App\Lenders\Integrations\Plenti\Requests\TestSecuredCredentialsRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Feature\Services\ConnectorsTest;

class PlentiConnectorsTest extends ConnectorsTest
{
    public static function createWorkingConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'plenti-secured',
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
            TestSecuredCredentialsRequest::class,
        ];

        yield 'Plenti - Unsecured' => [
            'plenti-unsecured',
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
            TestPersonalCredentialsRequest::class,
        ];
    }

    public static function failsToCreateConnectorThatDoesntWorkDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            TestSecuredCredentialsRequest::class,
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            TestPersonalCredentialsRequest::class,
        ];
    }

    public static function createConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner_id' => 'test_id', 'experience' => 'Standard', 'broker_email' => 'test@nodifi.com.au'],
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner_id' => 'test_id', 'experience' => 'PersonalLoanBroker', 'broker_email' => 'test@nodifi.com.au'],
        ];
    }

    public static function createInvalidConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured - Invalid connector type' => [
            [
                'connector-types' => 'connector-submission-plenti-secured',
                'settings' => ['partner-id' => 'test_id'],
                'users' => [static::ACTOR_ID],
            ],
            ['connector-type'],
        ];

        yield 'Plenti - Secured - Invalid settings' => [
            [
                'connector-type' => 'connector-submission-plenti-secured',
                'setting' => ['invalid-setting' => 'invalid'],
                'users' => [static::ACTOR_ID],
            ],
            ['settings'],
        ];

        yield 'Plenti - Secured - Invalid User' => [
            [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => ['invalid-setting' => 'invalid'],
                'user' => [static::ACTOR_ID],
            ],
            ['users'],
        ];

        yield 'Plenti - Secured - Missing user' => [
            [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => ['invalid-setting' => 'invalid'],
                'user' => [],
            ],
            ['users'],
        ];

        yield 'Plenti - Secured - Invalid users' => [
            [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => ['invalid-setting' => 'invalid'],
                'users' => [static::ACTOR_ID, 2, 3, 4],
            ],
            ['users'],
        ];
    }

    public static function updatesWorkingConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'plenti-secured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
            TestSecuredCredentialsRequest::class,
        ];

        yield 'Plenti - Unsecured' => [
            'plenti-unsecured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
            TestPersonalCredentialsRequest::class,
        ];
    }

    public static function failsToUpdateConnectorThatDoesntWorkDataProvider(): iterable
    {
        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            ['partner-id' => 'foo_updated', 'broker-email' => 'bar_updated@baz'],
            ['partner_id' => 'foo', 'experience' => 'PersonalLoanBroker', 'broker_email' => 'bar@baz'],
        ];

        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            ['partner-id' => 'foo_updated', 'broker-email' => 'bar_updated@baz'],
            ['partner_id' => 'foo', 'experience' => 'Standard', 'broker_email' => 'bar@baz'],
        ];
    }

    public static function updateConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner-id' => 'updated_test_id', 'broker-email' => 'test_updated@nodifi.com.au'],
            ['partner_id' => 'updated_test_id', 'experience' => 'Standard', 'broker_email' => 'test_updated@nodifi.com.au'],
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner-id' => 'updated_test_id', 'broker-email' => 'test_updated@nodifi.com.au'],
            ['partner_id' => 'updated_test_id', 'experience' => 'PersonalLoanBroker', 'broker_email' => 'test_updated@nodifi.com.au'],
        ];
    }

    public static function deleteConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
        ];
    }

    public static function updateInvalidConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner-ids' => 'updated_test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner_id' => 'test_id', 'experience' => 'Standard', 'broker_email' => 'test@nodifi.com.au'],
            ['partner-id'],
        ];
    }

    /**
     * @param  class-string|null  $request
     */
    #[DataProvider('createWorkingConnectorDataProvider')]
    #[Test]
    public function it_creates_a_working_connector($connectorName, $settingsMap, ?string $request = null): void
    {
        Saloon::fake([
            $request => MockResponse::fixture("plenti/connector-{$connectorName}-successful"),
        ]);

        parent::it_creates_a_working_connector($connectorName, $settingsMap);
    }

    /**
     * @param  class-string|null  $request
     */
    #[DataProvider('failsToCreateConnectorThatDoesntWorkDataProvider')]
    #[Test]
    public function it_fails_to_create_a_connector_that_doesnt_work($connectorTypeSlug, $settings, ?string $request = null): void
    {
        Saloon::fake([
            $request => MockResponse::fixture("plenti/connector-{$connectorTypeSlug}-unsuccessful-create"),
        ]);

        parent::it_fails_to_create_a_connector_that_doesnt_work($connectorTypeSlug, $settings, $request);
    }

    /**
     * @param  class-string|null  $request
     */
    #[DataProvider('updatesWorkingConnectorDataProvider')]
    #[Test]
    public function it_updates_a_working_connector($connectorName, $settings, $settingsMap, ?string $request = null): void
    {
        Saloon::fake([
            $request => MockResponse::fixture("plenti/connector-{$connectorName}-successful"),
        ]);

        parent::it_updates_a_working_connector($connectorName, $settings, $settingsMap, $request);
    }
}

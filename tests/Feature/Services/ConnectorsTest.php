<?php

namespace Tests\Feature\Services;

use App\Lenders\Credentials\Credentials;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\TenantedTestCase;

/**
 * @group Slow
 * @group Lenders
 * @group LenderConnectors
 */
class ConnectorsTest extends TenantedTestCase
{
    private const ACTOR_ID = '1';

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = $this->resolveActor('admin');
    }

    /**
     * @test
     *
     * @dataProvider createWorkingConnectorDataProvider
     */
    public function it_creates_a_working_connector($connectorName, $settingsMap): void
    {
        $methodName = (string) Str::of($connectorName)->camel();

        // We do this to retrieve connector settings with valid UAT credentials.
        $connector = Connector::factory()->{$methodName}()->create();
        $connector->delete();

        rescue(fn () => $this
            ->postJson(route('connectors.store'), [
                'connector-type' => $connector->type->slug,
                'settings' => $settingsMap($connector->settings),
                'users' => [static::ACTOR_ID],
            ], $this->authenticateAsActor())
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'type',
                    'owner-user-id',
                ],
            ])
            ->assertJsonPath('data.type', $connector->type->slug),
            fn () => $this->markTestSkipped("{$connectorName} is likely not responding at this time."),
            report: false
        );

        $this->assertEquals(1, Connector::count());
        $this->assertConnector(
            Connector::first(),
            ConnectorType::firstWhere('slug', $connector->type->slug),
            $connector->settings->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider failsToCreateConnectorThatDoesntWorkDataProvider
     */
    public function it_fails_to_create_a_connector_that_doesnt_work($connectorTypeSlug, $settings): void
    {
        rescue(fn () => $this
            ->postJson(route('connectors.store'), [
                'connector-type' => $connectorTypeSlug,
                'settings' => $settings,
                'users' => [static::ACTOR_ID],
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', ['settings'])
            ->assertJsonStructure([
                'status',
                'message',
                'fields',
            ]),
            fn () => $this->markTestSkipped("{$connectorTypeSlug} is likely not responding at this time."),
            report: false
        );
    }

    /**
     * @test
     *
     * @dataProvider createConnectorDataProvider
     */
    public function it_creates_a_connector($connectorTypeSlug, $settings, $expectedSettings, $testerResponse = []): void
    {
        Saloon::fake([
            MockResponse::make($testerResponse, 200),
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => $connectorTypeSlug,
                'settings' => $settings,
                'users' => [static::ACTOR_ID],
            ], $this->authenticateAsActor())
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'type',
                    'owner-user-id',
                ],
            ])
            ->assertJsonPath('data.type', $connectorTypeSlug);

        $this->assertDatabaseCount(Connector::class, 1);
        $this->assertConnector(
            Connector::first(),
            ConnectorType::firstWhere('slug', $connectorTypeSlug),
            $expectedSettings
        );
    }

    /**
     * @test
     *
     * @dataProvider createInvalidConnectorDataProvider
     */
    public function it_fails_to_create_connector_with_invalid_settings($request, $errorKeys): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $this
            ->postJson(route('connectors.store'), $request, $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', $errorKeys)
            ->assertJsonStructure([
                'status',
                'message',
                'fields',
            ]);
    }

    /** @test */
    public function it_fails_to_create_connector_if_one_exists(): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_SECURED);
        Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => $connectorType->makeCredentials([
                'partner-id' => 'test',
                'broker-email' => 'test@example',
            ]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => ConnectorType::PLENTI_SECURED,
                'settings' => [
                    'partner-id' => 'test',
                    'broker-email' => 'test@example',
                ],
                'users' => [static::ACTOR_ID],
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', ['connector-type'])
            ->assertJsonStructure([
                'status',
                'message',
                'fields',
            ]);
    }

    /**
     * @test
     *
     * @dataProvider unauthorisedUserProvider
     */
    public function it_fails_to_create_connector_with_unauthorised_user($username, $ownerUsername): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => [
                    'partner-id' => 'test_id',
                    'broker-email' => 'test@nodifi.com.au',
                ],
                'users' => [$this->resolveActor($ownerUsername)->id],
            ], $this->authenticateAs($this->resolveActor($username)))
            ->assertForbidden();
    }

    /**
     * @test
     *
     * @dataProvider authorisedUserProvider
     */
    public function it_creates_connector_with_authorised_user($username, $ownerUsername): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => [
                    'partner-id' => 'test_id',
                    'broker-email' => 'test@nodifi.com.au',
                ],
                'users' => [$this->resolveActor($ownerUsername)->id],
            ], $this->authenticateAs($this->resolveActor($username)))
            ->assertCreated();
    }

    /** @test */
    public function it_fails_to_create_connector_with_unauthenticated_user(): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => [
                    'partner-id' => 'test_id',
                    'broker-email' => 'test@nodifi.com.au',
                ],
                'users' => [static::ACTOR_ID],
            ])
            ->assertUnauthorized();
    }

    /** @test */
    public function it_correctly_handles_integers_when_validating_merchant_credentials(): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $this
            ->postJson(route('connectors.store'), [
                'connector-type' => 'connector-submission-pepper',
                'settings' => [
                    'client-id' => 'abc',
                    'client-secret' => 'def',
                    'loan-writer' => 'pepper@nodifi.test',
                    'merchant' => '1234',
                ],
                'users' => [static::ACTOR_ID],
            ], $this->authenticateAsActor())
            ->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'type',
                    'owner-user-id',
                ],
            ])
            ->assertJsonPath('data.type', 'connector-submission-pepper');
    }

    /**
     * @test
     *
     * @dataProvider updatesWorkingConnectorDataProvider
     */
    public function it_updates_a_working_connector($connectorName, $settings, $settingsMap): void
    {
        $methodName = (string) Str::of($connectorName)->camel();
        // We do this to retrieve connector settings with valid UAT credentials.
        $connector = Connector::factory()->{$methodName}()->create();
        $connector->delete();

        Connector::factory()->active()->create([
            'connector_type_id' => $connector->type->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connector->type), 'make'], [$settings]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        rescue(fn () => $this
            ->patchJson(route('connectors.update', Connector::first()->id), [
                'settings' => $settingsMap($connector->settings),
            ], $this->authenticateAsActor())
            ->assertNoContent(Response::HTTP_OK),
            fn () => $this->markTestSkipped("{$connectorName} is likely not responding at this time."),
            report: false
        );

        $this->assertEquals(1, Connector::count());
        $this->assertConnector(
            Connector::first(),
            $connector->type,
            $connector->settings->toArray()
        );
    }

    /**
     * @test
     *
     * @dataProvider failsToUpdateConnectorThatDoesntWorkDataProvider
     */
    public function it_fails_to_update_connector_that_doesnt_work($connectorSlug, $settings, $updatedSettings, $expectedSettings): void
    {
        $connectorType = ConnectorType::firstWhere('slug', $connectorSlug);

        Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [$settings]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this
            ->patchJson(route('connectors.update', Connector::first()->id), [
                'settings' => $updatedSettings,
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', ['settings'])
            ->assertJsonStructure([
                'status',
                'message',
                'fields',
            ]);

        $this->assertEquals(1, Connector::count());
        $this->assertConnector(
            Connector::first(),
            $connectorType,
            $expectedSettings
        );
    }

    /**
     * @test
     *
     * @dataProvider updateConnectorDataProvider
     */
    public function it_updates_a_connector(
        $connectorTypeSlug,
        $settings,
        $updatedSettings,
        $expectedSettings,
        $testerResponse = []
    ): void {
        Saloon::fake([
            MockResponse::make($testerResponse, 200),
        ]);

        $connectorType = ConnectorType::firstWhere('slug', $connectorTypeSlug);
        Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [$settings]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this
            ->patchJson(route('connectors.update', Connector::first()->id), [
                'settings' => $updatedSettings,
            ], $this->authenticateAsActor())
            ->assertNoContent(Response::HTTP_OK);

        $this->assertDatabaseCount(Connector::class, 1);
        $this->assertConnector(
            Connector::first(),
            $connectorType,
            $expectedSettings
        );
    }

    /**
     * @test
     *
     * @dataProvider updateInvalidConnectorDataProvider
     */
    public function it_fails_to_update_connector_with_invalid_settings(
        $connectorTypeSlug,
        $settings,
        $updatedSettings,
        $expectedSettings,
        $errorKeys
    ): void {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $connectorType = ConnectorType::firstWhere('slug', $connectorTypeSlug);
        Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [$settings]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        // Update with bad params.
        $this
            ->patchJson(route('connectors.update', Connector::first()->id), [
                'settings' => $updatedSettings,
            ], $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', $errorKeys)
            ->assertJsonStructure([
                'status',
                'message' => [],
                'fields' => [],
            ]);

        // Asserts the connector did not update.
        $this->assertDatabaseCount(Connector::class, 1);
        $this->assertConnector(
            Connector::first(),
            $connectorType,
            $expectedSettings
        );
    }

    /**
     * @test
     *
     * @dataProvider unauthorisedUserProvider
     */
    public function it_fails_to_update_connector_with_unauthorised_user($username, $ownerUsername): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_SECURED);
        $connector = Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au']]),
            'owner_user_id' => $this->resolveActor($ownerUsername)->id,
        ]);

        // Update with a different user.
        $this
            ->patchJson(route('connectors.update', Connector::first()->id), [
                'settings' => ['partner-id' => 'updated_test_id', 'broker_email' => 'updated@test'],
            ], $this->authenticateAs($this->resolveActor($username)))
            ->assertForbidden();

        // Asserts the connector did not update.
        $this->assertConnector(
            Connector::find($connector->id),
            $connectorType,
            ['partner_id' => 'test_id', 'experience' => 'Standard', 'broker_email' => 'test@nodifi.com.au'],
            $this->resolveActor($ownerUsername)->id
        );
    }

    /**
     * @test
     *
     * @dataProvider authorisedUserProvider
     */
    public function it_updates_connector_with_authorised_user($username, $ownerUsername): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_SECURED);
        $connector = Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au']]),
            'owner_user_id' => $this->resolveActor($ownerUsername)->id,
        ]);

        // Update with a different user.
        $this
            ->patchJson(route('connectors.update', Connector::first()->id), [
                'settings' => ['partner-id' => 'updated_test_id', 'broker-email' => 'updated@test'],
            ], $this->authenticateAs($this->resolveActor($username)))
            ->assertOk();

        // Asserts the connector updated.
        $this->assertConnector(
            Connector::find($connector->id),
            $connectorType,
            ['partner_id' => 'updated_test_id', 'experience' => 'Standard', 'broker_email' => 'updated@test'],
            $this->resolveActor($ownerUsername)->id
        );
    }

    /** @test */
    public function it_fails_to_update_connector_with_unauthenticated_user(): void
    {
        Saloon::fake([
            MockResponse::make([], 200),
        ]);

        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::PLENTI_SECURED);
        Connector::factory()->active()->create([
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au']]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this->patchJson(route('connectors.update', Connector::first()->id), [
            'settings' => ['updated_partner-id' => 'test_id'],
        ])->assertUnauthorized();
    }

    /** @test */
    public function it_displays_connectors(): void
    {
        $fields = ['owner_user_id' => static::ACTOR_ID];

        Connector::factory()->nowFinance()->active()->create($fields);
        Connector::factory()->societyOne()->active()->create($fields);
        Connector::factory()->societyOne()->inactive()->create($fields); // Inactive.
        Connector::factory()->nowFinance()->active()->create(); // Not owned.

        $this
            ->getJson(route('connectors.index', [
                'users' => [static::ACTOR_ID],
            ]), $this->authenticateAsActor())
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'type',
                        'owner-user-id',
                    ],
                ],
            ])
            ->assertJsonPath('data.0.type', ConnectorType::NOW_FINANCE)
            ->assertJsonPath('data.1.type', ConnectorType::SOCIETY_ONE)
            ->assertJsonCount(2, 'data');
    }

    /**
     * @test
     *
     * @dataProvider displayConnectorsInvalidRequestProvider
     */
    public function it_fails_to_display_connectors_for_invalid_requests($request, $errorKeys): void
    {
        $this
            ->getJson(route('connectors.index', $request), $this->authenticateAsActor())
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonPath('fields', $errorKeys)
            ->assertJsonStructure([
                'status',
                'message' => [],
                'fields' => [],
            ]);
    }

    /**
     * @test
     *
     * @dataProvider unauthorisedUserProvider
     */
    public function it_fails_to_display_connectors_for_unauthorised_users($username, $ownerUsername): void
    {
        $this
            ->getJson(route('connectors.index', [
                'users' => [$this->resolveActor($ownerUsername)->id],
            ]), $this->authenticateAs($this->resolveActor($username)))
            ->assertForbidden()
            ->assertJsonMissing(['owned-connectors' => []]);
    }

    /**
     * @test
     *
     * @dataProvider authorisedUserProvider
     */
    public function it_displays_connectors_for_authorised_users($username, $ownerUsername): void
    {
        $this
            ->getJson(route('connectors.index', [
                'users' => [$this->resolveActor($ownerUsername)->id],
            ]), $this->authenticateAs($this->resolveActor($username)))
            ->assertOk();
    }

    /** @test */
    public function it_fails_to_display_connectors_for_unauthenticated_users(): void
    {
        $this
            ->getJson(route('connectors.index', [
                'users' => [static::ACTOR_ID],
            ]))
            ->assertUnauthorized();
    }

    /**
     * @test
     *
     * @dataProvider deleteConnectorDataProvider
     */
    public function it_deletes_a_connector($connectorTypeSlug, $settings): void
    {
        $connectorType = ConnectorType::firstWhere('slug', $connectorTypeSlug);
        Connector::factory()->active()->create([
            'id' => 1,
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [$settings]),
            'owner_user_id' => static::ACTOR_ID,
        ]);
        $connector = Connector::factory()->active()->create([
            'id' => 2,
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array([Credentials::forConnectorType($connectorType), 'make'], [$settings]),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this
            ->deleteJson(route('connectors.destroy', $connector->id), [], $this->authenticateAsActor())
            ->assertNoContent(Response::HTTP_NO_CONTENT);

        $this->assertSame(1, Connector::count());
        $this->assertEquals(1, Connector::value('id'));
    }

    /** @test */
    public function it_fails_to_delete_if_not_found(): void
    {
        $connectorType = ConnectorType::firstWhere('slug', 'connector-submission-plenti-secured');
        Connector::factory()->active()->create([
            'id' => 1,
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array(
                [Credentials::forConnectorType($connectorType), 'make'],
                [['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au']]
            ),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this
            ->deleteJson(route('connectors.destroy', 2), [], $this->authenticateAsActor())
            ->assertNotFound();

        $this->assertDatabaseCount(Connector::class, 1);
    }

    /**
     * @test
     *
     * @dataProvider unauthorisedUserProvider
     */
    public function it_fails_to_delete_if_unauthorised($username, $ownerUsername): void
    {
        $connectorType = ConnectorType::firstWhere('slug', 'connector-submission-plenti-secured');
        Connector::factory()->active()->create([
            'id' => 1,
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array(
                [Credentials::forConnectorType($connectorType), 'make'],
                [['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au']]
            ),
            'owner_user_id' => $this->resolveActor($ownerUsername),
        ]);

        $this
            ->deleteJson(
                route('connectors.destroy', 1),
                [],
                $this->authenticateAs($this->resolveActor($username))
            )
            ->assertForbidden();

        $this->assertDatabaseCount(Connector::class, 1);
    }

    /** @test */
    public function it_fails_to_delete_if_unauthenticated(): void
    {
        $connectorType = ConnectorType::firstWhere('slug', 'connector-submission-plenti-secured');
        Connector::factory()->active()->create([
            'id' => 1,
            'connector_type_id' => $connectorType->id,
            'settings' => call_user_func_array(
                [Credentials::forConnectorType($connectorType), 'make'],
                [['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au']]
            ),
            'owner_user_id' => static::ACTOR_ID,
        ]);

        $this
            ->deleteJson(route('connectors.destroy', 1))
            ->assertUnauthorized();

        $this->assertDatabaseCount(Connector::class, 1);
    }

    public function createWorkingConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'plenti-secured',
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
        ];

        yield 'SimpleKYC' => [
            'simple-kyc',
            fn ($credentials) => [
                'username' => $credentials->username,
                'password' => $credentials->password,
                'subscription-key' => $credentials->subscriptionKey,
            ],
        ];

        yield 'Pepper - Consumer' => [
            'pepper-consumer',
            fn ($credentials) => [
                'loan-writer' => $credentials->loanWriter,
                'merchant' => $credentials->merchant,
            ],
        ];

        yield 'Pepper - Commercial' => [
            'pepper-commercial',
            fn ($credentials) => [
                'loan-writer' => $credentials->loanWriter,
                'merchant' => $credentials->merchant,
            ],
        ];

        yield 'Finance One' => [
            'finance-one',
            fn ($credentials) => [
                'broker-id' => $credentials->brokerId,
            ],
        ];

        yield 'Society One' => [
            'society-one',
            fn ($credentials) => [
                'aggregator-id' => $credentials->aggregatorId,
                'broker-id' => $credentials->brokerId,
                'api-key' => $credentials->apiKey,
            ],
        ];

        yield 'Plenti - Unsecured' => [
            'plenti-unsecured',
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
        ];
    }

    public function failsToCreateConnectorThatDoesntWorkDataProvider(): iterable
    {
        yield 'Society One' => [
            'connector-submission-society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
        ];

        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
        ];

        yield 'SimpleKYC' => [
            'connector-simple-kyc',
            ['username' => 'fake user', 'password' => 'fakepassword', 'subscription-key' => 'fake-subscription-key'],
        ];

        yield 'Pepper' => [
            'connector-submission-pepper',
            ['loan-writer' => 'bar@baz', 'merchant' => '1234'],
        ];
    }

    public function createConnectorDataProvider(): iterable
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

        yield 'Now Finance' => [
            'connector-submission-now-finance',
            ['token-key' => 'test_id'],
            ['token_key' => 'test_id'],
        ];

        yield 'Society One' => [
            'connector-submission-society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
            ['aggregator_id' => 'test_aggregator', 'broker_id' => 'test_broker', 'api_key' => 'test_api_key'],
        ];

        yield 'SimpleKYC' => [
            'connector-simple-kyc',
            ['username' => 'the-username', 'password' => 'the-password', 'subscription-key' => 'the-subscription-key'],
            ['username' => 'the-username', 'password' => 'the-password', 'subscription_key' => 'the-subscription-key'],
            ['response' => 200, 'message' => '', 'token' => ''],
        ];

        yield 'Pepper' => [
            'connector-submission-pepper',
            ['loan-writer' => 'test@nodifi.com.au', 'merchant' => '123'],
            ['loan_writer' => 'test@nodifi.com.au', 'merchant' => 123],
        ];
    }

    public function createInvalidConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured - Invalid connector type' => [
            [
                'connector-types' => 'connector-submission-plenti-secured',
                'settings' => ['partner-id' => 'test_id'],
                'users' => [static::ACTOR_ID],
            ],
            ['connector-type'],
        ];

        yield 'Society One - Invalid settings' => [
            [
                'connector-type' => 'connector-submission-society-one',
                'settings' => ['invalid-setting' => 'invalid'],
                'users' => [static::ACTOR_ID],
            ],
            ['aggregator-id', 'broker-id', 'api-key'],
        ];

        yield 'Plenti - Secured - Missing partner' => [
            [
                'connector-type' => 'connector-submission-plenti-secured',
                'settings' => ['invalid-setting' => 'invalid', 'broker-email' => 'test@nodifi.com.au'],
                'users' => [static::ACTOR_ID],
            ],
            ['partner-id'],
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

        yield 'Invalid connector type' => [
            [
                'connector-type' => 'not-a-connector-type',
                'settings' => ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
                'users' => [static::ACTOR_ID],
            ],
            ['connector-type'],
        ];

        yield 'SimpleKYC - Invalid settings' => [
            [
                'connector-type' => 'connector-simple-kyc',
                'settings' => ['username' => '', 'password' => '', 'subscription-key' => ''],
                'users' => [static::ACTOR_ID],
            ],
            ['username', 'password', 'subscription-key'],
        ];

        yield 'Pepper - Invalid settings' => [
            [
                'connector-type' => 'connector-submission-pepper',
                'settings' => ['loan-writer' => '', 'mechant' => ''],
                'users' => [static::ACTOR_ID],
            ],
            ['loan-writer', 'merchant'],
        ];
    }

    public function updatesWorkingConnectorDataProvider(): iterable
    {
        yield 'Society One' => [
            'society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
            fn ($credentials) => [
                'aggregator-id' => $credentials->aggregatorId,
                'broker-id' => $credentials->brokerId,
                'api-key' => $credentials->apiKey,
            ],
        ];

        yield 'Plenti - Unsecured' => [
            'plenti-unsecured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
        ];

        yield 'Plenti - Secured' => [
            'plenti-secured',
            ['partner-id' => 'foo', 'broker-email' => 'bar@baz'],
            fn ($credentials) => [
                'partner-id' => $credentials->partnerId,
                'broker-email' => $credentials->brokerEmail,
            ],
        ];

        yield 'SimpleKYC' => [
            'simple-kyc',
            ['username' => 'foo', 'password' => 'bar', 'subscription-key' => 'baz'],
            fn ($credentials) => [
                'username' => $credentials->username,
                'password' => $credentials->password,
                'subscription-key' => $credentials->subscriptionKey,
            ],
        ];

        yield 'Pepper - Consumer' => [
            'pepper-consumer',
            ['loan-writer' => 'bar@baz', 'merchant' => '123'],
            fn ($credentials) => [
                'loan-writer' => $credentials->loanWriter,
                'merchant' => $credentials->merchant,
            ],
        ];

        yield 'Pepper - Commercial' => [
            'pepper-commercial',
            ['loan-writer' => 'bar@baz', 'merchant' => '123'],
            fn ($credentials) => [
                'loan-writer' => $credentials->loanWriter,
                'merchant' => $credentials->merchant,
            ],
        ];
    }

    public function failsToUpdateConnectorThatDoesntWorkDataProvider(): iterable
    {
        yield 'Society One' => [
            'connector-submission-society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
            ['aggregator-id' => 'test_aggregator_updated', 'broker-id' => 'test_broker_updated', 'api-key' => 'test_api_key_updated'],
            ['aggregator_id' => 'test_aggregator', 'broker_id' => 'test_broker', 'api_key' => 'test_api_key'],
        ];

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

        yield 'SimpleKYC' => [
            'connector-simple-kyc',
            ['username' => 'foo', 'password' => 'bar', 'subscription-key' => 'baz'],
            ['username' => 'foo_updated', 'password' => 'bar_updated', 'subscription-key' => 'baz_updated'],
            ['username' => 'foo', 'password' => 'bar', 'subscription_key' => 'baz'],
        ];

        yield 'Pepper' => [
            'connector-submission-pepper',
            ['loan-writer' => 'bar@baz', 'merchant' => '123'],
            ['loan-writer' => 'bar_updated@baz', 'merchant' => '1234'],
            ['loan_writer' => 'bar@baz', 'merchant' => 123],
        ];
    }

    public function updateConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner-id' => 'updated_test_id', 'broker-email' => 'test_updated@nodifi.com.au'],
            ['partner_id' => 'updated_test_id', 'experience' => 'Standard', 'broker_email' => 'test_updated@nodifi.com.au'],
        ];

        yield 'Now Finance' => [
            'connector-submission-now-finance',
            ['token-key' => 'test_key'],
            ['token-key' => 'updated_test_key'],
            ['token_key' => 'updated_test_key'],
        ];

        yield 'Society One' => [
            'connector-submission-society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
            ['aggregator-id' => 'updated_test_aggregator', 'broker-id' => 'updated_test_broker', 'api-key' => 'updated_test_api_key'],
            ['aggregator_id' => 'updated_test_aggregator', 'broker_id' => 'updated_test_broker', 'api_key' => 'updated_test_api_key'],
        ];

        yield 'SimpleKYC' => [
            'connector-simple-kyc',
            ['username' => 'foo', 'password' => 'bar', 'subscription-key' => 'baz'],
            ['username' => 'foo_updated', 'password' => 'bar_updated', 'subscription-key' => 'baz_updated'],
            ['username' => 'foo_updated', 'password' => 'bar_updated', 'subscription_key' => 'baz_updated'],
            ['response' => 200, 'message' => '', 'token' => ''],
        ];

        yield 'Pepper' => [
            'connector-submission-pepper',
            ['loan-writer' => 'test@nodifi.com.au', 'merchant' => '123'],
            ['loan-writer' => 'test_updated@nodifi.com.au', 'merchant' => '1234'],
            ['loan_writer' => 'test_updated@nodifi.com.au', 'merchant' => 1234],
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner-id' => 'updated_test_id', 'broker-email' => 'test_updated@nodifi.com.au'],
            ['partner_id' => 'updated_test_id', 'experience' => 'PersonalLoanBroker', 'broker_email' => 'test_updated@nodifi.com.au'],
        ];
    }

    public function deleteConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
        ];

        yield 'Plenti - Unsecured' => [
            'connector-submission-plenti-unsecured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
        ];

        yield 'Now Finance' => [
            'connector-submission-now-finance',
            ['token-key' => 'test_key'],
        ];

        yield 'Society One' => [
            'connector-submission-society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
        ];

        yield 'SimpleKYC' => [
            'connector-simple-kyc',
            ['username' => 'foo', 'password' => 'bar', 'subscription-key' => 'baz'],
        ];

        yield 'Pepper' => [
            'connector-submission-pepper',
            ['loan-writer' => 'test@nodifi.com.au', 'merchant' => '123'],
        ];
    }

    public function updateInvalidConnectorDataProvider(): iterable
    {
        yield 'Plenti - Secured' => [
            'connector-submission-plenti-secured',
            ['partner-id' => 'test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner-ids' => 'updated_test_id', 'broker-email' => 'test@nodifi.com.au'],
            ['partner_id' => 'test_id', 'experience' => 'Standard', 'broker_email' => 'test@nodifi.com.au'],
            ['partner-id'],
        ];

        yield 'Now Finance' => [
            'connector-submission-now-finance',
            ['token-key' => 'test_key'],
            ['token-keys' => 'updated_test_key'],
            ['token_key' => 'test_key'],
            ['token-key'],
        ];

        yield 'Society One' => [
            'connector-submission-society-one',
            ['aggregator-id' => 'test_aggregator', 'broker-id' => 'test_broker', 'api-key' => 'test_api_key'],
            ['aggregator-id' => 'updated_test_aggregator', 'broker-ids' => 'updated_test_broker', 'api-key' => 'updated_test_api_key'],
            ['aggregator_id' => 'test_aggregator', 'broker_id' => 'test_broker', 'api_key' => 'test_api_key'],
            ['broker-id'],
        ];

        yield 'SimpleKYC' => [
            'connector-simple-kyc',
            ['username' => 'foo', 'password' => 'bar', 'subscription-key' => 'baz'],
            ['username' => 'foo_updated', 'password' => 'bar_updated', 'subscription-key' => ''],
            ['username' => 'foo', 'password' => 'bar', 'subscription_key' => 'baz'],
            ['subscription-key'],
        ];

        yield 'Pepper' => [
            'connector-submission-pepper',
            ['loan-writer' => 'bar@baz', 'merchant' => '123'],
            ['loan-writer' => 'bar@baz', 'merchant' => ''],
            ['loan_writer' => 'bar@baz', 'merchant' => 123],
            ['merchant'],
        ];
    }

    public function displayConnectorsInvalidRequestProvider(): iterable
    {
        yield 'Only one user allowed' => [
            ['users' => [1, 2]],
            ['users'],
        ];

        yield 'Non-existent user' => [
            ['users' => [10]],
            ['users'],
        ];

        yield 'No user provided' => [
            ['users' => []],
            ['users'],
        ];

        yield 'Nothing provided' => [
            [],
            ['users'],
        ];

        yield 'Non-numeric user provided' => [
            ['users' => ['foo']],
            ['users', 'users.0'],
        ];

        yield 'Missing user field' => [
            ['foo'],
            ['users'],
        ];
    }

    public function unauthorisedUserProvider(): iterable
    {
        yield 'User cannot access admin' => ['user', 'admin'];
        yield 'User cannot access tenant app manager' => ['user', 'tenant_app_manager'];
    }

    public function authorisedUserProvider(): iterable
    {
        yield 'User can access self' => ['user', 'user'];
        yield 'Admin can access user' => ['admin', 'user'];
        yield 'Tenant app manager can access admin' => ['tenant_app_manager', 'admin'];
        yield 'Tenant app manager can access user' => ['tenant_app_manager', 'user'];
        yield 'Admin can access admin' => ['admin', 'admin'];
    }

    private function assertConnector(Connector $connector, ConnectorType $connectorType, array $settings, $ownerId = ConnectorsTest::ACTOR_ID)
    {
        $this->assertEquals($connectorType->id, $connector->connector_type_id);
        $this->assertEquals($ownerId, $connector->owner_user_id);

        // Decrypt the settings and check those too.
        $credentials = Credentials::unlock($connector->settings);
        $this->assertEquals(json_encode($settings), $credentials->toJson());
    }
}

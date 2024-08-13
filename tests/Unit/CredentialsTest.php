<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\LenderSlug;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Integrations\Macquarie\Credentials\Macquarie;
use App\Lenders\Integrations\Morris\Credentials\Morris;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Pepper\Credentials\Pepper;
use App\Lenders\Integrations\Plenti\Credentials\Plenti;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Lenders\Integrations\Westpac\Credentials\Westpac;
use App\Lenders\Integrations\Wisr\Credentials\Secured;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Encryption\Encrypter;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 * @group LenderConnectorCredentials
 */
class CredentialsTest extends TenantedTestCase
{
    public static function connectorTypeLenderProvider(): iterable
    {
        yield 'Now Finance' => [
            'nowFinance',
            LenderSlug::NowFinance,
            NowFinance::class,
            'Unsecured',
        ];

        yield 'Plenti - Asset' => [
            'plentiSecured',
            LenderSlug::Plenti,
            PlentiSecured::class,
            'Secured',
        ];

        yield 'Plenti - Personal' => [
            'plentiUnsecured',
            LenderSlug::Plenti,
            PlentiUnsecured::class,
            'Unsecured',
        ];

        yield 'Society One' => [
            'societyOne',
            LenderSlug::SocietyOne,
            SocietyOne::class,
            'Unsecured',
        ];

        yield 'Finance One' => [
            'financeOne',
            LenderSlug::FinanceOne,
            FinanceOne::class,
            'Secured',
        ];
    }

    public static function oldCredentialsProvider(): iterable
    {
        yield 'Morris - Consolidated' => ['credentials/consolidated-morris', Morris::class];

        yield 'Morris - Secured' => ['credentials/old-morris-secured', Morris::class];

        yield 'NowFinance - Consolidated' => ['credentials/consolidated-now-finance', NowFinance::class];

        yield 'NowFinance - Personal' => ['credentials/old-now-finance-personal', NowFinance::class];

        yield 'Pepper - Commercial - Consolidated' => ['credentials/consolidated-pepper-commercial', Pepper::class];

        yield 'Pepper - Consumer - Consolidated' => ['credentials/consolidated-pepper-consumer', Pepper::class];

        yield 'Pepper - Secured' => ['credentials/old-pepper-secured', Pepper::class];

        yield 'Plenti - Secured' => ['credentials/old-plenti-secured', PlentiSecured::class];

        yield 'Plenti - Unsecured' => ['credentials/old-plenti-unsecured', PlentiUnsecured::class];

        yield 'Society One - Consolidated' => ['credentials/consolidated-society-one', SocietyOne::class];

        yield 'Society One - Personal' => ['credentials/old-society-one-personal', SocietyOne::class];

        yield 'Society One - Unsecured' => ['credentials/old-society-one-unsecured', SocietyOne::class];

        yield 'Wisr - Secured - Consolidated' => ['credentials/consolidated-wisr-secured', Wisr::class];

        yield 'Wisr - Secured' => ['credentials/old-wisr-secured', Wisr::class];

        yield 'Wisr - Unsecured - Consolidated' => ['credentials/consolidated-wisr-unsecured', Wisr::class];

        yield 'Wisr - Unsecured' => ['credentials/old-wisr-unsecured', Wisr::class];
    }

    public static function connectorTypesProvider(): iterable
    {
        yield 'Now Finance' => [
            ConnectorType::NOW_FINANCE,
            NowFinance::class,
            ['token-key' => 'the-token-key'],
            ['token_key' => 'the-token-key'],
        ];

        yield 'Plenti - Asset' => [
            ConnectorType::PLENTI_SECURED,
            PlentiSecured::class,
            ['partner-id' => 'the-asset-partner-id', 'broker-email' => 'asset.credentials@nodifi.test'],
            [
                'partner_id' => 'the-asset-partner-id',
                'experience' => 'Standard',
                'broker_email' => 'asset.credentials@nodifi.test',
            ],
        ];

        yield 'Plenti - Personal' => [
            ConnectorType::PLENTI_UNSECURED,
            PlentiUnsecured::class,
            ['partner-id' => 'the-personal-partner-id', 'broker-email' => 'personal.credentials@nodifi.test'],
            [
                'partner_id' => 'the-personal-partner-id',
                'experience' => 'PersonalLoanBroker',
                'broker_email' => 'personal.credentials@nodifi.test',
            ],
        ];

        yield 'Society One' => [
            ConnectorType::SOCIETY_ONE,
            SocietyOne::class,
            [
                'aggregator-id' => 'the-aggregator-id',
                'broker-id' => 'the-broker-id',
                'api-key' => 'the-api-key',
            ],
            [
                'aggregator_id' => 'the-aggregator-id',
                'broker_id' => 'the-broker-id',
                'api_key' => 'the-api-key',
            ],
        ];

        yield 'Simple KYC' => [
            ConnectorType::SIMPLE_KYC,
            SimpleKyc::class,
            [
                'username' => 'the username',
                'password' => '12345abc#!',
                'subscription-key' => 'the-subscription-key',
            ],
            [
                'username' => 'the username',
                'password' => '12345abc#!',
                'subscription_key' => 'the-subscription-key',
            ],
        ];

        yield 'Macquarie' => [
            ConnectorType::MACQUARIE,
            Macquarie::class,
            ['access-token' => 'the-access-token'],
            ['access_token' => 'the-access-token'],
        ];
    }

    public static function defaultCredentialsProvider(): iterable
    {
        yield 'Now Finance' => [
            LenderSlug::NowFinance,
            false,
            NowFinance::class,
            'now-finance',
            ['token-key' => 'the-token-key'],
            ['token-key' => 'the-token-key'],
        ];

        yield 'Plenti - Asset' => [
            LenderSlug::Plenti,
            true,
            PlentiSecured::class,
            'plenti',
            [
                'partner-asset-id' => 'the partner asset id',
                'email' => 'default.asset@nodifi.test',
            ],
            [
                'partner-id' => 'the partner asset id',
                'experience' => 'Standard',
                'broker-email' => 'default.asset@nodifi.test',
            ],
        ];

        yield 'Plenti - Personal' => [
            LenderSlug::Plenti,
            false,
            PlentiUnsecured::class,
            'plenti',
            [
                'partner-personal-id' => 'the partner personal id',
                'email' => 'default.personal@nodifi.test',
            ],
            [
                'partner-id' => 'the partner personal id',
                'experience' => 'PersonalLoanBroker',
                'broker-email' => 'default.personal@nodifi.test',
            ],
        ];

        yield 'Society One' => [
            LenderSlug::SocietyOne,
            false,
            SocietyOne::class,
            'society-one',
            [
                'aggregator-id' => 'default aggregator id',
                'broker-id' => 'default broker id',
                'api-key' => 'default api key',
            ],
            [
                'aggregator_id' => 'default aggregator id',
                'broker_id' => 'default broker id',
                'api_key' => 'default api key',
            ],
        ];

        yield 'Finance One' => [
            LenderSlug::FinanceOne,
            false,
            FinanceOne::class,
            'finance-one',
            [
                'broker-id' => 'the broker id',
            ],
            [
                'broker-id' => 'the broker id',
                'aggregator' => 'nodifi',
            ],
        ];

        yield 'Westpac' => [
            LenderSlug::Westpac,
            false,
            Westpac::class,
            'westpac',
            [
                'client_id' => 'the client id',
                'client_password' => 'the client password',
            ],
            [
                'client-id' => 'the client id',
                'client-password' => 'the client password',
                'user-id' => 'the client id',
            ],
        ];

        yield 'Capital' => [
            LenderSlug::Capital,
            false,
            Westpac::class,
            'westpac',
            [
                'client_id' => 'the client id',
                'client_password' => 'the client password',
            ],
            [
                'client-id' => 'the client id',
                'client-password' => 'the client password',
                'user-id' => 'the client id',
            ],
        ];
    }

    public static function financeOneAggregatorProvider(): iterable
    {
        yield 'LMG' => ['lmg', 'lmg', 'lmg-token'];

        yield 'NODIFI' => ['nodifi', 'nodifi', 'nodifi-token'];

        yield 'Existing saved credentials' => ['nodifi', null, 'nodifi-token'];
    }

    /**
     * @test
     *
     * @dataProvider connectorTypesProvider
     */
    public function it_can_resolve_provider_credentials(
        string $connectorType,
        string $credentialClass,
        array $settings,
        array $expected,
    ): void {
        /** @var \App\Models\Application\Connector $connector */
        $connector = Connector::factory()->create([
            'settings' => call_user_func_array([$credentialClass, 'make'], [$settings]),
        ]);

        $connector->type()->associate(ConnectorType::firstWhere('slug', $connectorType))->save();

        $this->assertInstanceOf($credentialClass, $connector->settings);
        $this->assertEqualsCanonicalizing($expected, $connector->settings->toArray());

        $this->assertNotSame($connector->settings->toJson(), $connector->settings->__toString());
    }

    /** @test */
    public function it_handles_a_connector_without_settings(): void
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = Connector::factory()->create();

        $this->assertNull($connector->settings);
    }

    /** @test */
    public function it_allows_direct_property_access_to_real_mapped_properties(): void
    {
        $class = new class() extends Credentials
        {
            protected string $accessibleKebab;

            protected string $accessibleSnake;

            public static function rules(): array
            {
                return [];
            }

            public static function default(): Credentials
            {
                return self::make();
            }
        };

        $credentials = new $class([
            'accessible-kebab' => 'the accessible kebab',
            'accessible_snake' => 'the accessible snake',
        ]);

        $this->assertArrayHasKey('accessible_kebab', $credentials->toArray());
        $this->assertArrayHasKey('accessible_snake', $credentials->toArray());

        $this->assertSame('the accessible kebab', $credentials->accessibleKebab);
        $this->assertSame('the accessible snake', $credentials->accessibleSnake);
    }

    /** @test */
    public function it_requires_mapping_of_credential_keys_to_real_properties(): void
    {
        $class = new class() extends Credentials
        {
            public static function rules(): array
            {
                return [];
            }

            public static function default(): Credentials
            {
                return self::make();
            }
        };

        $this->expectException(CredentialsException::class);

        new $class([
            'missing' => 'the missing property',
        ]);
    }

    /** @test */
    public function it_disallows_setting_of_arbitrary_properties(): void
    {
        $class = new class() extends Credentials
        {
            public static function rules(): array
            {
                return [];
            }

            public static function default(): Credentials
            {
                return self::make();
            }
        };

        $this->expectException(CredentialsException::class);

        $credentials = new $class();

        $credentials->dynamic = 'disallowed';
    }

    /** @test */
    public function it_disallows_direct_credential_access(): void
    {
        $nowFinance = NowFinance::make([
            'token-key' => 'the token key',
        ]);

        $this->expectException(CredentialsException::class);

        $nowFinance->credentials;
    }

    /**
     * @test
     *
     * @dataProvider connectorTypesProvider
     */
    public function it_requires_valid_lender_credentials(
        string $connectorType,
        string $credentialClass,
        array $credentials,
    ): void {
        try {
            call_user_func([$credentialClass, 'make'], []);
        } catch (ValidationException $e) {
            $this->assertEqualsCanonicalizing(array_keys($credentials), array_keys($e->errors()));
        }

        $this->assertInstanceOf(
            $credentialClass,
            call_user_func_array([$credentialClass, 'make'], [$credentials])
        );
    }

    /**
     * @test
     *
     * @dataProvider defaultCredentialsProvider
     *
     * @param  callable(): \App\Models\Application\Application  $application
     */
    public function it_resolves_default_lender_credentials(
        LenderSlug $lenderSlug,
        bool $secured,
        string $credentialClass,
        string $lender,
        array $config,
        array $defaults,
    ): void {
        config(["services.{$lender}" => $config]);

        $credentials = Credentials::defaultFor($lenderSlug, $secured);

        $this->assertInstanceOf($credentialClass, $credentials);
        $this->assertEqualsCanonicalizing($defaults, $credentials->toArray());
    }

    /** @test */
    public function it_handles_missing_lender_quote_algorithm(): void
    {
        $this->expectException(CredentialsException::class);

        Credentials::defaultFor('some-missing-lender');
    }

    /** @test */
    public function it_describes_the_credentials_object(): void
    {
        $this->assertSame(
            'Required credential values are: `token-key`',
            NowFinance::describe()
        );

        $this->assertSame(
            'Required credential values are: `partner-id`, `broker-email`',
            PlentiSecured::describe()
        );

        $this->assertSame(
            'Required credential values are: `partner-id`, `broker-email`',
            PlentiUnsecured::describe()
        );

        $this->assertSame(
            'Required credential values are: `aggregator-id`, `broker-id`, `api-key`',
            SocietyOne::describe()
        );

        $this->assertSame(
            'Required credential values are: `username`, `password`, `subscription-key`',
            SimpleKyc::describe()
        );

        $this->assertSame(
            'Required credential values are: `access-token`',
            Macquarie::describe()
        );
    }

    /** @test */
    public function it_throws_exception_when_plenti_experience_not_set(): void
    {
        $this->expectException(RuntimeException::class);

        /** @var \App\Lenders\Integrations\Plenti\Credentials\Plenti */
        $credentials = PlentiUnsetExperienceCredentials::default();

        $credentials->experience();
    }

    /**
     * @test
     *
     * @dataProvider connectorTypeLenderProvider
     */
    public function it_correctly_handles_connectors_with_lenders(
        string $state,
        LenderSlug $slug,
        ?string $class,
        string $loanType,
    ): void {
        $user = User::firstWhere('username', 'testing.admin');

        /** @var \App\Models\Application\Connector $connector */
        $user->ownedConnectors()->save(
            Connector::factory()->active()->{$state}()->make()
        );

        $application = $user->ownedApplications()->save(Application::factory()->make([
            'target' => null,
        ]));

        $application->loan()->save(
            Loan::factory()->consumerIndividual()->create([
                'actual_lender_id' => Lender::where('slug', $slug->value)->value('id'),
                'selected_lender_quote_algorithm_slug' => $slug,
                'loan_type' => $loanType,
            ])
        );

        $credentials = Credentials::forApplication($application);
        $this->assertInstanceOf($class, $credentials);
    }

    /** @test */
    public function it_returns_exception_when_connector_has_no_lender(): void
    {
        $user = User::firstWhere('username', 'testing.admin');

        /** @var \App\Models\Application\Connector $connector */
        $user->ownedConnectors()->save(
            Connector::factory()->active()->simpleKyc()->make()
        );

        $application = $user->ownedApplications()->save(Application::factory()->make([
            'target' => null,
        ]));

        $application->loan()->save(
            Loan::factory()->consumerIndividual()->create([
                'actual_lender_id' => Lender::where('slug', LenderSlug::NowFinance->value)->value('id'),
                'selected_lender_quote_algorithm_slug' => LenderSlug::NowFinance,
                'loan_type' => 'Unsecured',
            ])
        );

        $this->expectException(CredentialsException::class);
        Credentials::forApplication($application);
    }

    /** @test */
    public function it_handles_morris_no_default_credentials(): void
    {
        $this->expectException(CredentialsException::class);

        Credentials::defaultFor('morris');
    }

    /**
     * @test
     *
     * @dataProvider oldCredentialsProvider
     */
    public function it_remaps_old_lender_credentials_to_new_classes(
        string $fixture,
        string $credentialsClass,
    ): void {
        $id = DB::table('connectors')->insertGetId([
            'settings' => $this->app->make(Encrypter::class)->encrypt($this->fixture($fixture)),
        ]);

        $this->assertInstanceOf($credentialsClass, Connector::find($id)->settings);
    }

    /** @test */
    public function it_resolves_default_simple_kyc_credentials(): void
    {
        config(['services.simplekyc.verify_api' => [
            'username' => 'keanu reeves',
            'password' => 'notkeanu123!',
            'subscription_key' => 'the-subscription-key',
        ]]);

        $this->assertEqualsCanonicalizing([
            'username' => 'keanu reeves',
            'password' => 'notkeanu123!',
            'subscription-key' => 'the-subscription-key',
        ], SimpleKyc::default()->toArray());
    }

    /**
     * @test
     */
    public function it_resolves_default_wisr_partner_company_id_if_omitted(): void
    {
        config(['services.wisr' => [
            'partner-company-id' => 'uoshi9aetohB7She',
            'partner-id' => 'aey8Een9zi1Ongig',
            'subscription-id' => 'eiM2giphee6ahlug',
        ]]);

        $credentialsWithoutPartnerCompanyId = Secured::make(['partner-id' => 'abc123']);
        $this->assertEquals($credentialsWithoutPartnerCompanyId->partnerCompanyId, 'uoshi9aetohB7She');

        $credentialsWithPartnerCompanyId = Secured::make(['partner-id' => 'abc123', 'partner-company-id' => 'def456']);
        $this->assertEquals($credentialsWithPartnerCompanyId->partnerCompanyId, 'def456');
    }
}

class PlentiUnsetExperienceCredentials extends Plenti
{
    public static function default(): Credentials
    {
        return static::make([
            'partner-id' => 'foo',
            'broker-email' => 'bar@baz',
        ]);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use App\Nodifi\Lenders\Credentials\NowFinance;
use App\Nodifi\Lenders\Credentials\Plenti\Asset as PlentiAsset;
use App\Nodifi\Lenders\Credentials\Plenti\Personal as PlentiPersonal;
use App\Nodifi\Lenders\Credentials\SocietyOne;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 * @group LenderConnectorCredentials
 */
class CredentialsTest extends TenantedTestCase
{
    /**
     * @test
     * @dataProvider connectorTypesProvider
     */
    public function it_can_resolve_provider_credentials(
        string $connectorType,
        string $credentialClass,
        array $settings,
        array $expected
    ) {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create([
            'settings' => $settings,
        ]);
        $connector->type()->associate(ConnectorType::firstWhere('slug', $connectorType))->save();

        $credentials = Credentials::fromConnector($connector);

        $this->assertInstanceOf($credentialClass, $credentials);
        $this->assertEqualsCanonicalizing($expected, $credentials->toArray());

        $this->assertNotSame($credentials->toJson(), $credentials->__toString());
    }

    /** @test */
    public function it_handles_an_unknown_connector_type()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create();
        $connector->type()->associate(
            factory(ConnectorType::class)->make(['slug' => 'some-nonsense'])
        )->save();

        $this->expectException(CredentialsException::class);

        Credentials::fromConnector($connector);
    }

    /** @test */
    public function it_handles_a_missing_connector_type()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create();

        $this->expectException(CredentialsException::class);

        Credentials::fromConnector($connector);
    }

    /** @test */
    public function it_allows_direct_property_access_to_real_mapped_properties()
    {
        $class = new class extends Credentials {
            protected string $accessibleKebab;

            protected string $accessibleSnake;

            public function rules(): array
            {
                return [];
            }

            public static function default(): Credentials
            {
                return static::make();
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
    public function it_requires_mapping_of_credential_keys_to_real_properties()
    {
        $class = new class extends Credentials {
            public function rules(): array
            {
                return [];
            }

            public static function default(): Credentials
            {
                return static::make();
            }
        };

        $this->expectException(CredentialsException::class);

        new $class([
            'missing' => 'the missing property',
        ]);
    }

    /** @test */
    public function it_disallows_setting_of_arbitrary_properties()
    {
        $class = new class extends Credentials {
            public function rules(): array
            {
                return [];
            }

            public static function default(): Credentials
            {
                return static::make();
            }
        };

        $this->expectException(CredentialsException::class);

        $credentials = new $class();

        $credentials->dynamic = 'disallowed';
    }

    /** @test */
    public function it_disallows_direct_credential_access()
    {
        $nowFinance = NowFinance::make([
            'token-key' => 'the token key',
        ]);

        $this->expectException(CredentialsException::class);

        $nowFinance->credentials;
    }

    /**
     * @test
     * @dataProvider connectorTypesProvider
     */
    public function it_requires_valid_lender_credentials(
        string $connectorType,
        string $credentialClass,
        array $credentials
    ) {
        try {
            call_user_func([$credentialClass, 'make'], []);
        } catch (ValidationException $e) {
            foreach (array_keys($credentials) as $key) {
                $this->assertArrayHasKey($key, $e->errors());
            }
        }

        $this->assertInstanceOf(
            $credentialClass,
            call_user_func_array([$credentialClass, 'make'], [$credentials])
        );
    }

    /**
     * @test
     * @dataProvider defaultCredentialsProvider
     */
    public function it_resolves_default_lender_credentials(
        string $lenderQuoteAlgorithm,
        string $credentialClass,
        string $lender,
        array $config,
        array $defaults
    ) {
        config(["services.{$lender}" => $config]);

        $credentials = Credentials::defaultFor($lenderQuoteAlgorithm);

        $this->assertInstanceOf($credentialClass, $credentials);
        $this->assertEqualsCanonicalizing($defaults, $credentials->toArray());
    }

    /**
     * @test
     * @dataProvider defaultCredentialsProvider
     */
    public function it_resolves_default_lender_credentials_for_a_lender_quote_algorithm(
        string $lenderQuoteAlgorithm,
        string $credentialClass,
        string $lender,
        array $config,
        array $defaults
    ) {
        config(["services.{$lender}" => $config]);

        $lqa = LenderQuoteAlgorithm::firstWhere('slug', $lenderQuoteAlgorithm);

        if (is_null($lqa)) {
            $this->markTestIncomplete("The lender quote algorithm `{$lenderQuoteAlgorithm}` is not yet implemented");
        }

        $credentials = Credentials::defaultFor($lenderQuoteAlgorithm);

        $this->assertInstanceOf($credentialClass, $credentials);
        $this->assertEqualsCanonicalizing($defaults, $credentials->toArray());
    }

    public function connectorTypesProvider(): iterable
    {
        yield 'Now Finance' => [
            ConnectorType::NOW_FINANCE,
            NowFinance::class,
            ['token-key' => 'the-token-key'],
            ['token_key' => 'the-token-key'],
        ];

        yield 'Plenti - Asset' => [
            ConnectorType::PLENTI_ASSET,
            PlentiAsset::class,
            ['partner-id' => 'the-asset-partner-id'],
            [
                'partner_id' => 'the-asset-partner-id',
                'experience' => 'Standard',
            ],
        ];

        yield 'Plenti - Personal' => [
            ConnectorType::PLENTI_PERSONAL,
            PlentiPersonal::class,
            ['partner-id' => 'the-personal-partner-id'],
            [
                'partner_id' => 'the-personal-partner-id',
                'experience' => 'Personal',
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
    }

    public function defaultCredentialsProvider(): iterable
    {
        yield 'Now Finance' => [
            'api-personal-now-finance',
            NowFinance::class,
            'now-finance',
            ['token-key' => 'the-token-key'],
            ['token-key' => 'the-token-key'],
        ];

        yield 'Plenti - Asset' => [
            'api-asset-plenti',
            PlentiAsset::class,
            'plenti',
            ['partner-asset-id' => 'the partner asset id'],
            ['partner-id' => 'the partner asset id', 'experience' => 'Standard'],
        ];

        yield 'Plenti - Personal' => [
            'api-personal-plenti',
            PlentiPersonal::class,
            'plenti',
            ['partner-personal-id' => 'the partner personal id'],
            ['partner-id' => 'the partner personal id', 'experience' => 'Personal'],
        ];

        yield 'Society One' => [
            'api-personal-society-one',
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
    }
}

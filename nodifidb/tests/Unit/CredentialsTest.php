<?php

namespace Tests\Unit;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\NowFinance;
use App\Nodifi\Lenders\Credentials\Plenti\Asset as PlentiAsset;
use App\Nodifi\Lenders\Credentials\Plenti\Personal as PlentiPersonal;
use App\Nodifi\Lenders\Credentials\SocietyOne;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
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

        $this->expectException(InvalidArgumentException::class);

        Credentials::fromConnector($connector);
    }

    /** @test */
    public function it_handles_a_missing_connector_type()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create();

        $this->expectException(InvalidArgumentException::class);

        Credentials::fromConnector($connector);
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
}

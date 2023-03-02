<?php

namespace Tests\Unit;

use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ConnectorTest extends TenantedTestCase
{
    /** @test */
    public function it_encrypts_the_connector_credentials()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->state('now-finance')->create([
            'settings' => NowFinanceUnsecured::make($settings = [
                'token-key' => 'the-super-secret-key',
            ]),
        ]);

        $this->assertNotSame($settings, $connector->getOriginal('settings'));
    }

    /** @test */
    public function it_decrypts_the_connector_credentials()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create([
            'settings' => NowFinanceUnsecured::make([
                'token-key' => 'the-super-secret-key',
            ]),
        ]);

        $this->assertInstanceOf(NowFinanceUnsecured::class, $connector->settings);

        $this->assertEqualsCanonicalizing([
            'token_key' => 'the-super-secret-key',
        ], $connector->settings->toArray());
    }

    /** @test */
    public function it_resolves_credentials_from_a_connector()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create([
            'settings' => SocietyOneUnsecured::make([
                'aggregator-id' => 'the-aggregator-id',
                'broker-id' => 'the-broker-id',
                'api-key' => 'the-super-secret-key',
            ]),
        ]);
        $connector->type()->associate(ConnectorType::firstWhere('slug', 'connector-submission-personal-society-one'))->save();

        $this->assertInstanceOf(SocietyOneUnsecured::class, $connector->settings);

        $this->assertSame('the-aggregator-id', $connector->settings->aggregatorId);
        $this->assertSame('the-broker-id', $connector->settings->brokerId);
        $this->assertSame('the-super-secret-key', $connector->settings->apiKey);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal as NowFinancePersonal;
use App\Nodifi\Lenders\Credentials\SocietyOne\Personal as SocietyOnePersonal;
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
            'settings' => NowFinancePersonal::make($settings = [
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
            'settings' => NowFinancePersonal::make([
                'token-key' => 'the-super-secret-key',
            ]),
        ]);

        $this->assertInstanceOf(NowFinancePersonal::class, $connector->settings);

        $this->assertEqualsCanonicalizing([
            'token_key' => 'the-super-secret-key',
        ], $connector->settings->toArray());
    }

    /** @test */
    public function it_resolves_credentials_from_a_connector()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create([
            'settings' => SocietyOnePersonal::make([
                'aggregator-id' => 'the-aggregator-id',
                'broker-id' => 'the-broker-id',
                'api-key' => 'the-super-secret-key',
            ]),
        ]);
        $connector->type()->associate(ConnectorType::firstWhere('slug', 'connector-submission-personal-society-one'))->save();

        $this->assertInstanceOf(SocietyOnePersonal::class, $connector->settings);

        $this->assertSame('the-aggregator-id', $connector->settings->aggregatorId);
        $this->assertSame('the-broker-id', $connector->settings->brokerId);
        $this->assertSame('the-super-secret-key', $connector->settings->apiKey);
    }
}

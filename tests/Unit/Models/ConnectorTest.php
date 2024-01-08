<?php

namespace Tests\Unit\Models;

use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ConnectorTest extends TenantedTestCase
{
    use MocksSnowflakes;

    /** @test */
    public function it_encrypts_the_connector_credentials(): void
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = Connector::factory()->nowFinance()->create([
            'settings' => NowFinance::make($settings = [
                'token-key' => 'the-super-secret-key',
            ]),
        ]);

        $this->assertNotSame($settings, $connector->getOriginal('settings'));
    }

    /** @test */
    public function it_decrypts_the_connector_credentials(): void
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = Connector::factory()->create([
            'settings' => NowFinance::make([
                'token-key' => 'the-super-secret-key',
            ]),
        ]);

        $this->assertInstanceOf(NowFinance::class, $connector->settings);

        $this->assertEqualsCanonicalizing([
            'token_key' => 'the-super-secret-key',
        ], $connector->settings->toArray());
    }

    /** @test */
    public function it_resolves_credentials_from_a_connector(): void
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = Connector::factory()->create([
            'settings' => SocietyOne::make([
                'aggregator-id' => 'the-aggregator-id',
                'broker-id' => 'the-broker-id',
                'api-key' => 'the-super-secret-key',
            ]),
        ]);
        $connector->type()->associate(ConnectorType::firstWhere('slug', 'connector-submission-society-one'))->save();

        $this->assertInstanceOf(SocietyOne::class, $connector->settings);

        $this->assertSame('the-aggregator-id', $connector->settings->aggregatorId);
        $this->assertSame('the-broker-id', $connector->settings->brokerId);
        $this->assertSame('the-super-secret-key', $connector->settings->apiKey);
    }
}

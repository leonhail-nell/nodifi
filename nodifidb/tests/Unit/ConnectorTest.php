<?php

namespace Tests\Unit;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Lenders\Credentials\Credentials;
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
        $connector = factory(Connector::class)->create([
            'settings' => $settings = [
                'user' => 'connector.user',
                'key' => 'the-super-secret-key',
            ],
        ]);

        $this->assertNotSame($settings, $connector->getOriginal('settings'));
    }

    /** @test */
    public function it_decrypts_the_connector_credentials()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create([
            'settings' => $settings = [
                'user' => 'connector.user',
                'key' => 'the-super-secret-key',
            ],
        ]);

        $this->assertSame($settings, $connector->settings);
    }

    /** @test */
    public function it_resolves_credentials_from_a_connector()
    {
        /** @var \App\Models\Application\Connector $connector */
        $connector = factory(Connector::class)->create([
            'settings' => [
                'aggregator-id' => 'the-aggregator-id',
                'broker-id' => 'the-broker-id',
                'api-key' => 'the-super-secret-key',
            ],
        ]);
        $connector->type()->associate(ConnectorType::firstWhere('slug', 'connector-submission-personal-society-one'))->save();

        $this->assertInstanceOf(Credentials::class, $connector->credentials());

        $this->assertSame('the-aggregator-id', $connector->credentials()->aggregatorId);
        $this->assertSame('the-broker-id', $connector->credentials()->brokerId);
        $this->assertSame('the-super-secret-key', $connector->credentials()->apiKey);
    }
}

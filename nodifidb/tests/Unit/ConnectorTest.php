<?php

namespace Tests\Unit;

use App\Models\Application\Connector;
use Tests\TenantedTestCase;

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
}

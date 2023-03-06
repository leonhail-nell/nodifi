<?php

namespace Tests\Feature\SimpleKyc;

use Illuminate\Support\Facades\Config;
use Tests\TestCase;

abstract class SimpleKycTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->ensureSimpleKycConfigured();
    }

    protected function ensureSimpleKycConfigured(): void
    {
        if (! $config = Config::get('services.simplekyc')) {
            $this->skip('Credentials not configured in services.simplekyc.');
        }

        foreach (['ocp_apim_subscription_key', 'api.base_url', 'api.username', 'api.password'] as $key) {
            if (blank(data_get($config, $key))) {
                $this->skip("{$key} is not set.");
            }
        }
    }

    private function skip(string $message): void
    {
        $this->markTestSkipped("SimpleKYC: {$message}");
    }
}

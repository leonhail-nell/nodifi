<?php

declare(strict_types=1);

namespace App\Providers;

use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\Credentials\Credentials;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AwsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BedrockAgentRuntimeClient::class, $this->buildBedrockAgentRuntimeClient(...));
    }

    private function buildBedrockAgentRuntimeClient(): BedrockAgentRuntimeClient
    {
        return new BedrockAgentRuntimeClient([
            'version' => '2023-07-26',
            'region' => 'ap-southeast-2',
            'credentials' => new Credentials(
                key: Config::get('services.insights.bedrock.credentials.key'),
                secret: Config::get('services.insights.bedrock.credentials.secret')
            ),
        ]);
    }
}

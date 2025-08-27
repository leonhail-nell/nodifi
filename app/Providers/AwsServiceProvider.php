<?php

declare(strict_types=1);

namespace App\Providers;

use App\Insights\Actions\ConverseWithBedrock;
use Aws\BedrockAgent\BedrockAgentClient;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Credentials\Credentials;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class AwsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(BedrockAgentRuntimeClient::class, $this->buildBedrockAgentRuntimeClient(...));
        $this->app->bind(BedrockRuntimeClient::class, $this->buildBedrockRuntimeClient(...));
        $this->app->bind(BedrockAgentClient::class, $this->buildBedrockAgentClient(...));
        $this->app->when(ConverseWithBedrock::class)
            ->needs('$streamingBedrockRuntimeClient')
            ->give(fn () => $this->buildStreamingBedrockRuntimeClient());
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
            'http' => [
                'stream' => true,
            ],
        ]);
    }

    private function buildBedrockRuntimeClient(): BedrockRuntimeClient
    {
        return new BedrockRuntimeClient([
            'version' => '2023-09-30',
            'region' => 'ap-southeast-2',
            'credentials' => new Credentials(
                key: Config::get('services.insights.bedrock.credentials.key'),
                secret: Config::get('services.insights.bedrock.credentials.secret')
            ),
        ]);
    }

    private function buildStreamingBedrockRuntimeClient(): BedrockRuntimeClient
    {
        return new BedrockRuntimeClient([
            'version' => '2023-09-30',
            'region' => 'ap-southeast-2',
            'credentials' => new Credentials(
                key: Config::get('services.insights.bedrock.credentials.key'),
                secret: Config::get('services.insights.bedrock.credentials.secret')
            ),
            'http' => [
                'stream' => true,
            ],
        ]);
    }

    private function buildBedrockAgentClient(): BedrockAgentClient
    {
        return new BedrockAgentClient([
            'version' => '2023-06-05',
            'region' => 'ap-southeast-2',
            'credentials' => new Credentials(
                key: Config::get('services.insights.bedrock.credentials.key'),
                secret: Config::get('services.insights.bedrock.credentials.secret')
            ),
        ]);
    }
}

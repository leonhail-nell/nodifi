<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Laravel\Ai\Gateway\TextGenerationOptions;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Providers\AnthropicProvider;
use Laravel\Ai\Providers\AzureOpenAiProvider;
use Laravel\Ai\Providers\CohereProvider;
use Laravel\Ai\Providers\DeepSeekProvider;
use Laravel\Ai\Providers\GeminiProvider;
use Laravel\Ai\Providers\GroqProvider;
use Laravel\Ai\Providers\MistralProvider;
use Laravel\Ai\Providers\OpenAiProvider;
use Laravel\Ai\Providers\OpenRouterProvider;
use Laravel\Ai\Providers\XaiProvider;
use Laravel\Ai\Responses\AgentResponse;

final class SpanCallMetadataData
{
    public function __construct(
        public readonly ?string $invocationId = null,
        public readonly ?float $temperature = null,
        public readonly ?int $maxTokens = null,
        public readonly ?int $maxSteps = null,
        public readonly ?int $agentTimeout = null,
        public readonly ?string $modelName = null,
        public readonly ?string $modelProvider = null,
    ) {}

    public static function fromLaravelAgent(
        AgentPrompt $prompt,
        ?AgentResponse $agentResponse = null,
    ): self {
        $options = TextGenerationOptions::forAgent($prompt->agent);

        return new self(
            invocationId: $agentResponse?->invocationId ?: '',
            temperature: $options->temperature,
            maxTokens: $options->maxTokens,
            maxSteps: $options->maxSteps,
            agentTimeout: $prompt->timeout,
            modelName: $prompt->model,
            modelProvider: match ($prompt->provider::class) {
                /**
                 * @see https://docs.datadoghq.com/llm_observability/monitoring/cost/#supported-providers
                 * @see https://github.com/pydantic/genai-prices/tree/main?tab=readme-ov-file#providers
                 */
                GeminiProvider::class => 'gemini',
                AnthropicProvider::class => 'anthropic',
                AzureOpenAiProvider::class => 'azure',
                OpenAiProvider::class => 'openai',
                CohereProvider::class => 'cohere',
                DeepSeekProvider::class => 'deepseek',
                GroqProvider::class => 'groq',
                MistralProvider::class => 'mistral',
                OpenRouterProvider::class => 'openrouter',
                XaiProvider::class => 'xai',
                default => 'unknown',
            },
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'model_name' => $this->modelName,
            'model_provider' => $this->modelProvider,
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,

            // Datadog uses the above keys internally, which means they
            // will not always be displayed. So, we also add them with
            // different metadata keys here.
            'agent_temperature' => $this->temperature,
            'agent_max_tokens' => $this->maxTokens,
            'agent_max_steps' => $this->maxSteps,
            'agent_timeout' => $this->agentTimeout,
            'agent_invocation_id' => $this->invocationId,
        ], fn ($value) => ! is_null($value));
    }
}

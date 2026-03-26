<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceInputs;

use App\Insights\Data\TraceInputData;
use Laravel\Ai\Gateway\TextGenerationOptions;
use Laravel\Ai\Prompts\AgentPrompt;

class LaravelAgentInputData extends TraceInputData
{
    public function __construct(
        public ?string $agent = null,
        public ?string $prompt = null,
        public ?string $instructions = null,
        public ?array $attachments = null,
        public ?string $provider = null,
        public ?string $model = null,
        public ?int $timeout = null,
        public ?float $temperature = null,
        public ?int $maxTokens = null,
        public ?int $maxSteps = null,
    ) {}

    public static function fromAgentPrompt(AgentPrompt $agentPrompt): self
    {
        $options = TextGenerationOptions::forAgent($agentPrompt->agent);

        return new self(
            agent: $agentPrompt->agent::class,
            provider: $agentPrompt->provider::class,
            prompt: $agentPrompt->prompt,
            instructions: (string) $agentPrompt->agent->instructions(),
            attachments: $agentPrompt->attachments->map->name()->all(),
            model: $agentPrompt->model,
            timeout: $agentPrompt->timeout,
            temperature: $options->temperature,
            maxTokens: $options->maxTokens,
            maxSteps: $options->maxSteps,
        );
    }
}

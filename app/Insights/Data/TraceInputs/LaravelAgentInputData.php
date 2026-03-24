<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceInputs;

use App\Insights\Data\TraceInputData;
use Laravel\Ai\Prompts\AgentPrompt;

class LaravelAgentInputData extends TraceInputData
{
    public function __construct(
        public string $agent,
        public string $prompt,
        public array $attachments,
        public string $provider,
        public string $model,
        public ?int $timeout = null,
    ) {}

    public static function fromAgentPrompt(AgentPrompt $agentPrompt): self
    {
        return new self(
            agent: $agentPrompt->agent::class,
            provider: $agentPrompt->provider::class,
            prompt: $agentPrompt->prompt,
            attachments: $agentPrompt->attachments->map->name()->all(),
            model: $agentPrompt->model,
            timeout: $agentPrompt->timeout,
        );
    }
}

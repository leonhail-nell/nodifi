<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Result;
use Illuminate\Support\Collection;

final class ConverseWithBedrock
{
    public function __construct(
        private BedrockRuntimeClient $bedrockRuntimeClient,
    ) {}

    public function converse(InsightsInteraction $interaction, Collection $retrieveResults, string $content): Result
    {
        $converseRequest = $this->buildConverseRequest($interaction, $retrieveResults, $content);

        return $this->bedrockRuntimeClient->converse($converseRequest);
    }

    public function converseStream(InsightsInteraction $interaction, Collection $retrieveResults, string $content): Result
    {
        $converseRequest = $this->buildConverseRequest($interaction, $retrieveResults, $content);

        return app('aws.streaming-bedrock-runtime-client')->converseStream($converseRequest);
    }

    private function buildConverseRequest(InsightsInteraction $interaction, Collection $retrieveResults, string $content): array
    {
        $conversationMessages = $interaction->messages->map(function (InsightsInteractionMessage $message) {
            return [
                'role' => strtolower($message->role->value),
                'content' => [
                    [
                        'text' => $message->content,
                    ],
                ],
            ];
        })->toArray();

        $userMessage = $interaction->messages()->create([
            'role' => Role::User,
            'content' => $content,
        ]);

        $request = [
            'modelId' => $interaction->llm_model->toBedrockModelId(),
            'messages' => [
                ...$conversationMessages,
                $this->constructMessage($content, $retrieveResults, $interaction),
            ],
            'system' => [
                [
                    'text' => 'You are a helpful assistant designed to help brokers analyse lender policies and answer product-specific questions.',
                ],
            ],
            'inferenceConfig' => [
                'temperature' => 0,
            ],
        ];

        $userMessage->update([
            'request' => $request,
        ]);

        return $request;
    }

    private function constructMessage(string $content, Collection $retrieveResults, InsightsInteraction $interaction): array
    {
        $template = $interaction->messages->isEmpty()
            ? 'prompts.initial-prompt'
            : 'prompts.conversation-prompt';

        $prompt = view($template, [
            'userInput' => $content,
            'contextData' => $retrieveResults,
        ])->render();

        return [
            'role' => strtolower(Role::User->value),
            'content' => [
                [
                    'text' => $prompt,
                ],
            ],
        ];
    }
}

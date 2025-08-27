<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Result;
use Illuminate\Support\Collection;

final readonly class ConverseWithBedrock
{
    public function __construct(
        private BedrockRuntimeClient $bedrockRuntimeClient,
        private BedrockRuntimeClient $streamingBedrockRuntimeClient,
    ) {}

    public function converse(InsightsInteraction $interaction, Collection $retrieveResults, string $content): Result
    {
        $converseRequest = $this->buildConverseRequest($interaction, $retrieveResults, $content);

        return $this->bedrockRuntimeClient->converse($converseRequest);
    }

    public function converseStream(InsightsInteraction $interaction, Collection $retrieveResults, string $content): Result
    {
        $converseRequest = $this->buildConverseRequest($interaction, $retrieveResults, $content);

        return $this->streamingBedrockRuntimeClient->converseStream($converseRequest);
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
                $this->constructMessage($content, $retrieveResults),
            ],
            'system' => [
                [
                    'text' => $interaction->prompt?->prompt ?? '',
                ],
            ],
            'inferenceConfig' => [
                'maxTokens' => 4096,
                'temperature' => 0,
                'topP' => 0.9,
            ],
        ];

        $userMessage->update([
            'request' => $request,
        ]);

        return $request;
    }

    private function constructMessage(string $content, Collection $retrieveResults): array
    {
        $documents = $retrieveResults->map(fn (BedrockRetrieveResult $chunk) => BedrockRetrieveResult::toXmlString($chunk));

        $prompt = <<<XML
        <user-query>
        Based on the documents provided, please answer the following query: {$content}
        </user-query>
        XML;

        return [
            'role' => strtolower(Role::User->value),
            'content' => [
                [
                    'text' => $documents->isEmpty() ? $prompt : $documents."\n".$prompt,
                ],
            ],
        ];
    }
}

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
        $conversationMessages = $interaction->conversation_messages->map(function (InsightsInteractionMessage $message) {
            return [
                'role' => strtolower($message->role->value),
                'content' => [
                    [
                        'text' => $message->llm_input ?? $message->content,
                    ],
                ],
            ];
        })->toArray();

        $message = $this->constructMessage($content, $retrieveResults, $interaction);

        $userMessage = $interaction->messages()->create([
            'role' => Role::User,
            'content' => $content,
            'llm_input' => $this->buildUserPrompt($content, $retrieveResults, $interaction),
        ]);

        $request = [
            'modelId' => $interaction->llm_model->toBedrockModelId(),
            'messages' => [
                ...$conversationMessages,
                $message,
            ],
            'system' => [
                [
                    'text' => 'You are an experienced and helpful asset finance broker success manager with a clear understanding of lender policies. You provide professional, short and clear responses for queries directly related to the users questions.',
                ],
            ],
            'inferenceConfig' => [
                'temperature' => $interaction->temperature ?? 0.2,
            ],
        ];

        $userMessage->update([
            'request' => $request,
        ]);

        return $request;
    }

    private function constructMessage(string $content, Collection $retrieveResults, InsightsInteraction $interaction): array
    {
        return [
            'role' => strtolower(Role::User->value),
            'content' => [
                [
                    'text' => $this->buildUserPrompt($content, $retrieveResults, $interaction),
                ],
            ],
        ];
    }

    private function buildUserPrompt(string $content, Collection $retrieveResults, InsightsInteraction $interaction): string
    {
        $isFirstMessage = $interaction->conversation_messages->isEmpty();

        return $isFirstMessage
            ? $this->renderInitialPrompt($content, $retrieveResults, $interaction)
            : $this->renderConversationPrompt($content, $retrieveResults);
    }

    private function renderInitialPrompt(string $content, Collection $retrieveResults, InsightsInteraction $interaction): string
    {
        return view('prompts.initial-prompt', [
            'userInput' => $content,
            'contextData' => $retrieveResults,
            'taskPrompt' => $interaction->task_prompt,
        ])->render();
    }

    private function renderConversationPrompt(string $content, Collection $retrieveResults): string
    {
        return view('prompts.conversation-prompt', [
            'userInput' => $content,
            'contextData' => $retrieveResults,
        ])->render();
    }
}

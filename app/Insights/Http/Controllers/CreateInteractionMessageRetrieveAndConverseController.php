<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Actions\StreamAwsBedrockConverse;
use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\Role;
use App\Insights\Http\Requests\CreateInteractionMessageRequest;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class CreateInteractionMessageRetrieveAndConverseController
{
    public function __construct(
        private BedrockAgentRuntimeClient $bedrockAgentRuntimeClient,
        private BedrockRuntimeClient $bedrockRuntimeClient,
    ) {}

    public function __invoke(
        InsightsInteraction $interaction,
        CreateInteractionMessageRequest $request,
        StreamAwsBedrockConverse $streamAwsBedrockConverse,
    ): StreamedResponse {
        $retrieveRequest = $this->buildRetrieveRequest($interaction, $request->input('content'));
        $retrieveResponse = $this->bedrockAgentRuntimeClient->retrieve($retrieveRequest);

        $retrieveResults = collect($retrieveResponse['retrievalResults'] ?? [])
            ->map(BedrockRetrieveResult::fromArray(...));

        return response()->stream(
            function () use ($interaction, $streamAwsBedrockConverse, $retrieveResults, $request) {
                $response = $this->bedrockRuntimeClient->converseStream($this->buildConverseRequest($interaction, $retrieveResults, $request));

                $result = $streamAwsBedrockConverse->__invoke($response->get('stream'));

                $interaction->messages()->create([
                    'role' => Role::Assistant,
                    'content' => implode('', $result->textChunks),
                    'response' => $result->messageChunks,
                ]);
            },
            Response::HTTP_CREATED,
            [
                'Content-Type' => 'text/event-stream',
                'Cache-Control' => 'no-cache',
                'X-Accel-Buffering' => 'no',
                'x-vercel-ai-ui-message-stream' => 'v1',
            ]
        );
    }

    private function buildRetrieveRequest(InsightsInteraction $interaction, string $content): array
    {
        $request = [
            'retrievalQuery' => [
                'text' => $content,
            ],
            'retrievalConfiguration' => [
                'vectorSearchConfiguration' => [
                    'numberOfResults' => 5,
                ],
            ],
            'knowledgeBaseId' => $interaction->knowledge_base->toBedrockKnowledgeBaseId(),
        ];

        return $request;
    }

    private function buildConverseRequest(InsightsInteraction $interaction, Collection $retrieveResults, CreateInteractionMessageRequest $request): array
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
            'content' => $request->input('content'),
        ]);

        $request = [
            'modelId' => $interaction->llm_model->toBedrockModelId(),
            'messages' => [
                ...$conversationMessages,
                $this->constructMessage($request->input('content'), $retrieveResults),
            ],
            'system' => [
                [
                    'text' => $interaction->prompt?->prompt ?? '',
                ],
            ],
            'inferenceConfig' => [
                'maxTokens' => 4096,
                'temperature' => 0.1,
                'topP' => 0.9,
            ],
            'http' => [
                'stream' => true,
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

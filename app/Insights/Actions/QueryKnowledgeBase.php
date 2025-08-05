<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteractionMessage;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;

final readonly class QueryKnowledgeBase
{
    public function __construct(private BedrockAgentRuntimeClient $bedrockAgentRuntimeClient) {}

    public function __invoke(InsightsInteractionMessage $userMessage): InsightsInteractionMessage
    {
        $interaction = $userMessage->interaction;

        $request = $this->buildRequest($userMessage);

        $userMessage->update([
            'request' => $request,
        ]);

        $response = $this->bedrockAgentRuntimeClient->retrieveAndGenerate($request);

        if (is_null($interaction->session_id)) {
            $interaction->update([
                'session_id' => $response->search('sessionId'),
            ]);
        }

        return $interaction->messages()->create([
            'role' => Role::Assistant,
            'content' => $response->search('output.text'),
            'response' => $response->toArray(),
        ]);
    }

    private function buildRequest(InsightsInteractionMessage $interactionMessage): array
    {
        $request = [
            'input' => [
                'text' => $interactionMessage->content,
            ],
            'retrieveAndGenerateConfiguration' => [
                'type' => 'KNOWLEDGE_BASE',
                'knowledgeBaseConfiguration' => [
                    'knowledgeBaseId' => $interactionMessage->interaction->knowledge_base->toBedrockKnowledgeBaseId(),
                    'modelArn' => $interactionMessage->interaction->llm_model->toBedrockModelId(),
                    'generationConfiguration' => [
                        'promptTemplate' => [
                            'textPromptTemplate' => $interactionMessage->interaction->prompt?->prompt ?: '',
                        ],
                    ],
                    'retrievalConfiguration' => [
                        'vectorSearchConfiguration' => [
                            'numberOfResults' => 50,
                            'filter' => [
                                'andAll' => [
                                    [
                                        'equals' => [
                                            'key' => 'LenderIsActive',
                                            'value' => true,
                                        ],
                                    ],
                                    [
                                        'equals' => [
                                            'key' => 'ApplicantType',
                                            'value' => 'Consumer',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        // Only add sessionId if it exists
        if (filled($interactionMessage->interaction->session_id)) {
            $request['sessionId'] = $interactionMessage->interaction->session_id;
        }

        return $request;
    }
}

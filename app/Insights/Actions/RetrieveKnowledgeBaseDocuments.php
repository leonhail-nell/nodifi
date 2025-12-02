<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\KnowledgeBase;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Illuminate\Support\Collection;

final readonly class RetrieveKnowledgeBaseDocuments
{
    public function __construct(
        private BedrockAgentRuntimeClient $bedrockAgentRuntimeClient,
    ) {}

    /**
     * Retrieve knowledge base documents.
     *
     * @return Collection<BedrockRetrieveResult>
     */
    public function __invoke(string $content, KnowledgeBase $knowledgeBase): Collection
    {
        $retrieveRequest = $this->buildRetrieveRequest($knowledgeBase, $content);
        $retrieveResponse = $this->bedrockAgentRuntimeClient->retrieve($retrieveRequest);

        return collect($retrieveResponse['retrievalResults'] ?? [])
            ->map(BedrockRetrieveResult::fromBedrockResult(...));
    }

    private function buildRetrieveRequest(KnowledgeBase $knowledgeBase, string $content): array
    {
        return [
            'retrievalQuery' => [
                'text' => $content,
            ],
            'retrievalConfiguration' => [
                'vectorSearchConfiguration' => [
                    'overrideSearchType' => 'HYBRID',
                    'numberOfResults' => 20,
                ],
            ],
            'knowledgeBaseId' => $knowledgeBase->toBedrockKnowledgeBaseId(),
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Insights\Pipelines;

use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Support\Collection;

class KnowledgeBaseRagContext
{
    public function __construct(
        public ?string $interactionMessageId = null,
        public ?string $evaluationRunId = null,
        public ?string $turnId = null,
        // Decomposition specific fields
        public ?string $userQuery = null,
        /** @var \Illuminate\Support\Collection<array-key, \App\Insights\Pipelines\KnowledgeBaseMessage>|null */
        public ?Collection $conversationHistory = null,
        public ?array $decomposedQueries = null,
        public int $decomposeQueryInputTokens = 0,
        public int $decomposeQueryOutputTokens = 0,
        // Retrieval specific fields
        public ?int $numberOfRetrievalResults = null,
        public ?KnowledgeBase $knowledgeBase = null,
        public ?ApplicationType $applicationType = null,
        /** @var \Illuminate\Support\Collection<array-key, \App\Insights\Data\BedrockRetrieveResult>|null */
        public ?Collection $retrievalResults = null,
        // Llm generation specific fields
        public ?LlmModel $llmModel = null,
        public ?float $temperature = null,
        public ?string $systemPrompt = null,
        public ?string $taskPrompt = null,
        public ?string $response = null,
        public ?string $scratchpadContent = null,
        public mixed $resultIterator = null,
        public bool $stream = false,
        public int $llmInputTokens = 0,
        public int $llmOutputTokens = 0,
        public ?string $llmInput = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            interactionMessageId: $data['interactionMessageId'] ?? null,
            evaluationRunId: $data['evaluationRunId'] ?? null,
            turnId: $data['turnId'] ?? null,
            userQuery: $data['userQuery'] ?? null,
            conversationHistory: $data['conversationHistory'] ?? null,
            decomposedQueries: $data['decomposedQueries'] ?? null,
            decomposeQueryInputTokens: $data['decomposeQueryInputTokens'] ?? 0,
            decomposeQueryOutputTokens: $data['decomposeQueryOutputTokens'] ?? 0,
            numberOfRetrievalResults: $data['numberOfRetrievalResults'] ?? null,
            knowledgeBase: $data['knowledgeBase'] ?? null,
            applicationType: $data['applicationType'] ?? null,
            retrievalResults: $data['retrievalResults'] ?? null,
            llmModel: $data['llmModel'] ?? null,
            temperature: $data['temperature'] ?? null,
            systemPrompt: $data['systemPrompt'] ?? null,
            taskPrompt: $data['taskPrompt'] ?? null,
            response: $data['response'] ?? null,
            scratchpadContent: $data['scratchpadContent'] ?? null,
            resultIterator: $data['resultIterator'] ?? null,
            stream: $data['stream'] ?? false,
            llmInputTokens: $data['llmInputTokens'] ?? 0,
            llmOutputTokens: $data['llmOutputTokens'] ?? 0,
        );
    }

    public function withDecomposeQuery(
        ?array $decomposedQueries = null,
        ?int $decomposeQueryInputTokens = null,
        ?int $decomposeQueryOutputTokens = null,
    ): self {
        return new self(
            interactionMessageId: $this->interactionMessageId,
            evaluationRunId: $this->evaluationRunId,
            turnId: $this->turnId,
            userQuery: $this->userQuery,
            conversationHistory: $this->conversationHistory,
            decomposedQueries: $decomposedQueries ?? $this->decomposedQueries,
            decomposeQueryInputTokens: $decomposeQueryInputTokens ?? $this->decomposeQueryInputTokens,
            decomposeQueryOutputTokens: $decomposeQueryOutputTokens ?? $this->decomposeQueryOutputTokens,
            numberOfRetrievalResults: $this->numberOfRetrievalResults,
            knowledgeBase: $this->knowledgeBase,
            applicationType: $this->applicationType,
            retrievalResults: $this->retrievalResults,
            llmModel: $this->llmModel,
            temperature: $this->temperature,
            systemPrompt: $this->systemPrompt,
            taskPrompt: $this->taskPrompt,
            response: $this->response,
            scratchpadContent: $this->scratchpadContent,
            resultIterator: $this->resultIterator,
            stream: $this->stream,
            llmInputTokens: $this->llmInputTokens,
            llmOutputTokens: $this->llmOutputTokens,
        );
    }

    public function withRetrievalResults(
        ?Collection $retrievalResults = null,
    ): self {
        return new self(
            interactionMessageId: $this->interactionMessageId,
            evaluationRunId: $this->evaluationRunId,
            turnId: $this->turnId,
            userQuery: $this->userQuery,
            conversationHistory: $this->conversationHistory,
            decomposedQueries: $this->decomposedQueries,
            decomposeQueryInputTokens: $this->decomposeQueryInputTokens,
            decomposeQueryOutputTokens: $this->decomposeQueryOutputTokens,
            numberOfRetrievalResults: $this->numberOfRetrievalResults,
            knowledgeBase: $this->knowledgeBase,
            applicationType: $this->applicationType,
            retrievalResults: $retrievalResults ?? $this->retrievalResults,
            llmModel: $this->llmModel,
            temperature: $this->temperature,
            systemPrompt: $this->systemPrompt,
            taskPrompt: $this->taskPrompt,
            response: $this->response,
            scratchpadContent: $this->scratchpadContent,
            resultIterator: $this->resultIterator,
            stream: $this->stream,
            llmInputTokens: $this->llmInputTokens,
            llmOutputTokens: $this->llmOutputTokens,
        );
    }

    public function withLlmGeneration(
        ?string $response = null,
        ?string $scratchpadContent = null,
        mixed $resultIterator = null,
        ?int $llmInputTokens = null,
        ?int $llmOutputTokens = null,
        ?string $llmInput = null,
    ): self {
        return new self(
            interactionMessageId: $this->interactionMessageId,
            evaluationRunId: $this->evaluationRunId,
            turnId: $this->turnId,
            userQuery: $this->userQuery,
            conversationHistory: $this->conversationHistory,
            decomposedQueries: $this->decomposedQueries,
            decomposeQueryInputTokens: $this->decomposeQueryInputTokens,
            decomposeQueryOutputTokens: $this->decomposeQueryOutputTokens,
            numberOfRetrievalResults: $this->numberOfRetrievalResults,
            knowledgeBase: $this->knowledgeBase,
            applicationType: $this->applicationType,
            retrievalResults: $this->retrievalResults,
            llmModel: $this->llmModel,
            temperature: $this->temperature,
            systemPrompt: $this->systemPrompt,
            taskPrompt: $this->taskPrompt,
            response: $response ?? $this->response,
            scratchpadContent: $scratchpadContent ?? $this->scratchpadContent,
            resultIterator: $resultIterator ?? $this->resultIterator,
            stream: $this->stream,
            llmInputTokens: $llmInputTokens ?? $this->llmInputTokens,
            llmOutputTokens: $llmOutputTokens ?? $this->llmOutputTokens,
            llmInput: $llmInput ?? $this->llmInput
        );
    }
}

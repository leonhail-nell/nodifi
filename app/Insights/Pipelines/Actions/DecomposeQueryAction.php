<?php

declare(strict_types=1);

namespace App\Insights\Pipelines\Actions;

use App\Insights\Contracts\TraceableAction;
use App\Insights\Data\TraceInputs\DecomposeQueryInputData;
use App\Insights\Data\TraceOutputs\DecomposeQueryOutputData;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Closure;
use Exception;
use Illuminate\Support\Facades\Log;
use Saloon\XmlWrangler\XmlReader;

final class DecomposeQueryAction implements TraceableAction
{
    public function __construct(
        private BedrockRuntimeClient $bedrockRuntimeClient,
    ) {}

    public function __invoke(KnowledgeBaseRagContext $context, Closure $next): KnowledgeBaseRagContext
    {
        try {
            Log::info('Decomposing user query', ['query' => $context->userQuery]);

            $request = $this->buildConverseRequest($context);

            Log::info('Sending request to converse', ['request' => $request]);

            $response = $this->bedrockRuntimeClient->converse($request);
            $responseContent = $response['output']['message']['content'][0]['text'] ?? '';

            $result = $this->parseDecompositionResponse($responseContent, $context);

            return $next($context->withDecomposeQuery(
                decomposedQueries: $result,
                decomposeQueryInputTokens: $response['usage']['inputTokens'] ?? null,
                decomposeQueryOutputTokens: $response['usage']['outputTokens'] ?? null,
            ));
        } catch (Exception $e) {
            Log::error('Query decomposition failed', [
                'error' => $e->getMessage(),
                'query' => $context->userQuery,
            ]);

            return $next($context->withDecomposeQuery(
                decomposedQueries: null,
            ));
        }
    }

    public function traceStepType(): TraceStepType
    {
        return TraceStepType::QueryDecomposition;
    }

    public function traceInputData(KnowledgeBaseRagContext $context): DecomposeQueryInputData
    {
        return DecomposeQueryInputData::fromKnowledgeBaseRagContext($context);
    }

    public function traceOutputData(KnowledgeBaseRagContext $result): DecomposeQueryOutputData
    {
        return DecomposeQueryOutputData::fromKnowledgeBaseRagContext($result);
    }

    private function buildConverseRequest(KnowledgeBaseRagContext $context): array
    {
        return [
            'modelId' => LlmModel::ClaudeSonnet35->toBedrockModelId(),
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'text' => $this->buildDecompositionPrompt($context),
                        ],
                    ],
                ],
            ],
            'inferenceConfig' => [
                'temperature' => 0,
            ],
        ];
    }

    private function buildDecompositionPrompt(KnowledgeBaseRagContext $context): string
    {
        return view('prompts.query-decomposition', [
            'userQuery' => $context->userQuery,
            'conversationHistory' => $context->conversationHistory,
        ])->render();
    }

    private function parseDecompositionResponse(string $responseContent, KnowledgeBaseRagContext $context): array
    {
        $fallbackQuery = [$context->userQuery];

        Log::info('Decomposed response content', ['content' => $responseContent]);

        if (empty($responseContent)) {
            Log::warning('Empty decomposition response, using fallback query');

            return $fallbackQuery;
        }

        $xmlContent = "<root>{$responseContent}</root>";

        try {
            $reader = XmlReader::fromString($xmlContent);
            $generatedQueries = collect($reader->value('generated_queries')->get());
            $standaloneQuestion = collect($reader->value('standalone_question')->get());

            $subQueries = $generatedQueries->pluck('query')
                ->flatten()
                ->map(fn ($query) => trim($query))
                ->filter()
                ->values();

            if ($subQueries->isEmpty()) {
                Log::warning('No sub-queries extracted, using original query only', [
                    'original_query' => $context->userQuery,
                ]);

                return $fallbackQuery;
            }

            $allQueries = collect($fallbackQuery)
                ->concat($standaloneQuestion)
                ->concat($subQueries)
                ->unique()
                ->values();

            Log::info('Query decomposition completed', [
                'standalone_query' => $context->userQuery,
                'sub_queries' => $subQueries->toArray(),
                'total_queries' => $allQueries->count(),
                'queries_for_retrieval' => $allQueries->toArray(),
            ]);

            return $allQueries->values()->toArray();
        } catch (Exception $e) {
            Log::error('Failed to parse decomposition XML response', [
                'error' => $e->getMessage(),
                'content' => $responseContent,
                'fallback_query' => $context->userQuery,
            ]);

            return $fallbackQuery;
        }
    }
}

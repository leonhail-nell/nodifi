<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\LlmModel;
use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteraction;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Saloon\XmlWrangler\XmlReader;

final readonly class DecomposeQuery
{
    public function __construct(
        private BedrockRuntimeClient $bedrockRuntimeClient,
    ) {}

    public function __invoke(string $userQuery, InsightsInteraction $interaction): Collection
    {
        try {
            Log::info('Decomposing user query', ['query' => $userQuery]);

            $request = $this->buildConverseRequest($userQuery, $interaction);

            Log::info('Sending request to converse', ['request' => $request]);

            $response = $this->bedrockRuntimeClient->converse($request);
            $responseContent = $response['output']['message']['content'][0]['text'] ?? '';

            $interaction->messages()->create([
                'role' => Role::System,
                'content' => $responseContent,
                'request' => $request,
                'response' => $response->toArray(),
                'input_token_count' => $response['usage']['inputTokens'] ?? 0,
                'output_token_count' => $response['usage']['outputTokens'] ?? 0,
            ]);

            return $this->parseDecompositionResponse($responseContent, $userQuery);
        } catch (Exception $e) {
            Log::error('Query decomposition failed', [
                'error' => $e->getMessage(),
                'query' => $userQuery,
            ]);

            // Fallback to original query
            return collect([$userQuery]);
        }
    }

    private function buildConverseRequest(string $userQuery, InsightsInteraction $interaction): array
    {
        return [
            'modelId' => LlmModel::ClaudeSonnet35->toBedrockModelId(),
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'text' => $this->buildDecompositionPrompt($userQuery, $interaction),
                        ],
                    ],
                ],
            ],
            'inferenceConfig' => [
                'temperature' => 0,
            ],
        ];
    }

    private function buildDecompositionPrompt(string $userQuery, InsightsInteraction $interaction): string
    {
        return view('prompts.query-decomposition', [
            'userQuery' => $userQuery,
            'conversationHistory' => $interaction->messages()->userAndAssistant()->orderBy('created_at')->get(),
        ])->render();
    }

    private function parseDecompositionResponse(string $responseContent, string $userQuery): Collection
    {
        $fallbackQuery = collect([$userQuery]);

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
                    'original_query' => $userQuery,
                ]);

                return $fallbackQuery;
            }

            $allQueries = $fallbackQuery
                ->concat($standaloneQuestion)
                ->concat($subQueries)
                ->unique()
                ->values();

            Log::info('Query decomposition completed', [
                'standalone_query' => $userQuery,
                'sub_queries' => $subQueries->toArray(),
                'total_queries' => $allQueries->count(),
                'queries_for_retrieval' => $allQueries->toArray(),
            ]);

            return $allQueries;
        } catch (Exception $e) {
            Log::error('Failed to parse decomposition XML response', [
                'error' => $e->getMessage(),
                'content' => $responseContent,
                'fallback_query' => $userQuery,
            ]);

            return $fallbackQuery;
        }
    }
}

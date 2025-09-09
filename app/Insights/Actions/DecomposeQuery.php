<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Result;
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

            return $this->parseDecompositionResponse($response, $userQuery);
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
            'conversationHistory' => $interaction->messages()->orderBy('created_at')->get(),
        ])->render();
    }

    private function parseDecompositionResponse(Result $response, string $fallbackQuery): Collection
    {
        $content = $response['output']['message']['content'][0]['text'] ?? '';

        Log::info('Decomposed response content', ['content' => $content]);

        if (empty($content)) {
            Log::warning('Empty decomposition response, using fallback query');

            return collect([$fallbackQuery]);
        }

        $xmlContent = "<root>{$content}</root>";

        try {
            $reader = XmlReader::fromString($xmlContent);
            $queryValues = collect($reader->value('generated_queries')->get());
            $standaloneQuestion = collect($reader->value('standalone_question')->get());

            $subQueries = $queryValues->pluck('query')
                ->flatten()
                ->map(fn ($query) => trim($query))
                ->filter()
                ->values();

            if ($subQueries->isEmpty()) {
                Log::warning('No sub-queries extracted, using original query only', [
                    'original_query' => $fallbackQuery,
                ]);

                return collect([$fallbackQuery]);
            }

            $allQueries = $standaloneQuestion->concat($subQueries)->unique()->values();

            Log::info('Query decomposition completed', [
                'standalone_query' => $fallbackQuery,
                'sub_queries' => $subQueries->toArray(),
                'total_queries' => $allQueries->count(),
                'queries_for_retrieval' => $allQueries->toArray(),
            ]);

            return $allQueries;
        } catch (Exception $e) {
            Log::error('Failed to parse decomposition XML response', [
                'error' => $e->getMessage(),
                'content' => $content,
                'fallback_query' => $fallbackQuery,
            ]);

            return collect([$fallbackQuery]);
        }
    }
}

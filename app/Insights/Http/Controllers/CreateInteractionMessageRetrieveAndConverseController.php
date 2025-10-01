<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Actions\ConverseWithBedrock;
use App\Insights\Actions\DecomposeQuery;
use App\Insights\Actions\RetrieveQueries;
use App\Insights\Actions\StreamAwsBedrockConverse;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\Role;
use App\Insights\Http\Requests\CreateInteractionMessageRequest;
use App\Models\Application\InsightsInteraction;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class CreateInteractionMessageRetrieveAndConverseController
{
    public function __construct(
        private RetrieveQueries $retrieveQueries,
        private DecomposeQuery $decomposeQuery,
        private ConverseWithBedrock $converseWithBedrock,
    ) {}

    public function __invoke(
        InsightsInteraction $interaction,
        CreateInteractionMessageRequest $request,
        StreamAwsBedrockConverse $streamAwsBedrockConverse,
    ): StreamedResponse {
        $queries = $this->decomposeQuery->__invoke($request->input('content'), $interaction);

        $retrieveResults = $this->retrieveQueries->__invoke($queries, KnowledgeBase::LenderFacets);

        return response()->stream(
            function () use ($interaction, $streamAwsBedrockConverse, $retrieveResults, $request) {
                DB::transaction(function () use ($interaction, $streamAwsBedrockConverse, $retrieveResults, $request) {
                    $response = $this->converseWithBedrock->converseStream($interaction, $retrieveResults, $request->input('content'));

                    $message = $interaction->messages()->create([
                        'role' => Role::Assistant,
                        'content' => '',
                    ]);

                    $result = $streamAwsBedrockConverse->__invoke($response->get('stream'), $message);

                    $message->update([
                        'content' => implode('', $result->textChunks),
                        'response' => $result->messageChunks,
                        'input_token_count' => $result->inputTokens,
                        'output_token_count' => $result->outputTokens,
                    ]);
                });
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
}

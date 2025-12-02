<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers\Console;

use App\Insights\Actions\ConverseWithBedrock;
use App\Insights\Actions\CreateInteraction;
use App\Insights\Actions\DecomposeQuery;
use App\Insights\Actions\RetrieveQueries;
use App\Insights\Actions\StreamAwsBedrockConverse;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\Role;
use App\Insights\Http\Requests\Console\InteractionConsoleChatRequest;
use App\Models\Application\InsightsInteraction;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class InteractionConsoleChatController
{
    public function __construct(
        private RetrieveQueries $retrieveQueries,
        private DecomposeQuery $decomposeQuery,
        private ConverseWithBedrock $converseWithBedrock,
        private CreateInteraction $createInteraction,
    ) {}

    public function __invoke(
        InteractionConsoleChatRequest $request,
        StreamAwsBedrockConverse $streamAwsBedrockConverse,
    ): StreamedResponse {
        $interaction = $request->has('interactionId')
            ? InsightsInteraction::whereId($request->input('interactionId'))->firstOrFail()
            : $this->createInteraction->__invoke(
                createdBy: $request->authenticatedUser(),
                insight: Insight::KnowledgeBase,
                title: $request->input('content'),
                llmModel: LlmModel::ClaudeSonnet4,
                knowledgeBase: KnowledgeBase::LenderFacets,
                systemRole: $request->input('systemRole'),
                taskPrompt: $request->input('taskPrompt'),
                applicationTypes: $request->enums('applicationType', ApplicationType::class) ?: [ApplicationType::ConsumerAsset],
                temperature: is_null($request->input('temperature')) ? null : $request->float('temperature'),
                numberOfRetrievalResults: is_null($request->input('numberOfRetrievalResults')) ? null : $request->integer('numberOfRetrievalResults'),
            );

        $queries = $this->decomposeQuery->__invoke($request->input('content'), $interaction);

        /** @var \App\Nodifi\BrokerBible\Enums\ApplicationType $applicationType */
        $applicationType = $interaction->application_types?->first() ?? ApplicationType::ConsumerAsset;

        $retrieveResults = $this->retrieveQueries->__invoke(
            queries: $queries,
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: $applicationType
        );

        return response()->stream(
            function () use ($interaction, $streamAwsBedrockConverse, $retrieveResults, $request) {
                DB::transaction(function () use ($interaction, $streamAwsBedrockConverse, $retrieveResults, $request) {
                    $response = $this->converseWithBedrock->converseStream($interaction, $retrieveResults, $request->input('content'));

                    $message = $interaction->messages()->create([
                        'role' => Role::Assistant,
                        'content' => '',
                        'retrieval_results' => $retrieveResults->values()->all(),
                    ]);

                    $result = $streamAwsBedrockConverse->__invoke($response->get('stream'), $message);

                    $message->update([
                        'content' => $result->content,
                        'scratchpad_content' => $result->scratchpadContent,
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

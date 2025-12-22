<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers\Console;

use App\Insights\Actions\CreateInteraction;
use App\Insights\Actions\StreamAwsBedrockConverse;
use App\Insights\Data\TraceOutputs\ConverseWithBedrockOutputData;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\Role;
use App\Insights\Enums\TraceStepType;
use App\Insights\Http\Requests\Console\InteractionConsoleChatRequest;
use App\Insights\Pipelines\KnowledgeBaseMessage;
use App\Insights\Pipelines\KnowledgeBaseRag;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Models\Application\InsightsInteraction;
use App\Models\Evaluations\TraceRun;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class InteractionConsoleChatController
{
    public function __construct(
        private CreateInteraction $createInteraction,
        private KnowledgeBaseRag $knowledgeBaseRag,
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

        // Capture conversation history BEFORE creating the user message
        // This ensures we correctly detect if this is the first message
        $conversationHistory = $interaction->conversation_messages->map(KnowledgeBaseMessage::fromInteractionMessage(...));

        $userMessage = $interaction->messages()->create([
            'role' => Role::User,
            'content' => $request->input('content'),
        ]);

        $context = $this->knowledgeBaseRag->__invoke(
            new KnowledgeBaseRagContext(
                interactionMessageId: $userMessage->id,
                userQuery: $request->input('content'),
                conversationHistory: $conversationHistory,
                knowledgeBase: KnowledgeBase::LenderFacets,
                applicationType: $interaction->application_types?->first() ?? ApplicationType::ConsumerAsset,
                llmModel: $interaction->llm_model,
                taskPrompt: $interaction->task_prompt,
                temperature: $interaction->temperature,
                numberOfRetrievalResults: $interaction->number_of_retrieval_results,
                stream: true,
            )
        );

        $userMessage->update([
            'llm_input' => $context->llmInput,
        ]);

        return response()->stream(
            function () use ($interaction, $streamAwsBedrockConverse, $context, $userMessage) {
                DB::transaction(function () use ($interaction, $streamAwsBedrockConverse, $context, $userMessage) {
                    $message = $interaction->messages()->create([
                        'role' => Role::Assistant,
                        'content' => '',
                        'retrieval_results' => $context->retrievalResults?->values()->all() ?? [],
                    ]);

                    $result = $streamAwsBedrockConverse->__invoke($context->resultIterator->get('stream'), $message);

                    $message->update([
                        'content' => $result->content,
                        'scratchpad_content' => $result->scratchpadContent,
                        'response' => $result->messageChunks,
                        'input_token_count' => $result->inputTokens,
                        'output_token_count' => $result->outputTokens,
                    ]);

                    TraceRun::where('interaction_message_id', $userMessage->id)
                        ->where('step_type', TraceStepType::LlmGeneration->value)
                        ->where('finished_at', null)
                        ->first()
                        ?->update([
                            'output_data' => new ConverseWithBedrockOutputData(
                                content: $result->content,
                                scratchpadContent: $result->scratchpadContent,
                                inputTokens: $result->inputTokens,
                                outputTokens: $result->outputTokens,
                                llmInput: $context->llmInput,
                            ),
                            'finished_at' => now()->format('Y-m-d H:i:s.u'),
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

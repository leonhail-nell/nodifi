<?php

declare(strict_types=1);

namespace App\Insights\Pipelines\Actions;

use App\Insights\Contracts\TraceableAction;
use App\Insights\Data\TraceInputs\ConverseWithBedrockInputData;
use App\Insights\Data\TraceOutputs\ConverseWithBedrockOutputData;
use App\Insights\Enums\Role;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\KnowledgeBaseMessage;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\Result;
use Closure;
use Illuminate\Support\Str;

final readonly class ConverseWithBedrockAction implements TraceableAction
{
    public function __construct(
        private BedrockRuntimeClient $bedrockRuntimeClient,
    ) {}

    public function __invoke(KnowledgeBaseRagContext $context, Closure $next): KnowledgeBaseRagContext
    {
        $userPrompt = $this->buildUserPrompt($context);

        if ($context->stream) {
            $result = $this->converseStream($context);

            return $next($context->withLlmGeneration(
                resultIterator: $result,
                llmInput: $userPrompt,
            ));
        }

        $result = $this->converse($context);
        $output = $result['output']['message']['content'][0]['text'] ?? '';
        $parsed = $this->parseOutput($output);

        return $next($context->withLlmGeneration(
            response: $parsed['response'],
            scratchpadContent: $parsed['scratchpad'],
            llmInput: $userPrompt,
            llmInputTokens: $result['usage']['inputTokens'],
            llmOutputTokens: $result['usage']['outputTokens'],
        ));
    }

    public function traceStepType(): TraceStepType
    {
        return TraceStepType::LlmGeneration;
    }

    public function traceInputData(KnowledgeBaseRagContext $context): ConverseWithBedrockInputData
    {
        return ConverseWithBedrockInputData::fromKnowledgeBaseRagContext($context);
    }

    public function traceOutputData(KnowledgeBaseRagContext $result): ConverseWithBedrockOutputData
    {
        return ConverseWithBedrockOutputData::fromKnowledgeBaseRagContext($result);
    }

    public function converse(KnowledgeBaseRagContext $context): Result
    {
        $converseRequest = $this->buildConverseRequest($context);

        return $this->bedrockRuntimeClient->converse($converseRequest);
    }

    public function converseStream(KnowledgeBaseRagContext $context): Result
    {
        $converseRequest = $this->buildConverseRequest($context);

        return app('aws.streaming-bedrock-runtime-client')->converseStream($converseRequest);
    }

    private function buildConverseRequest(KnowledgeBaseRagContext $context): array
    {
        $conversationMessages = $context->conversationHistory?->map(function (KnowledgeBaseMessage $message) {
            return [
                'role' => strtolower($message->role->value),
                'content' => [
                    [
                        'text' => $message->content,
                    ],
                ],
            ];
        })->toArray() ?? [];

        $request = [
            'modelId' => $context->llmModel?->toBedrockModelId(),
            'messages' => [
                ...$conversationMessages,
                $this->constructMessage($context),
            ],
            'system' => [
                [
                    'text' => 'You are an experienced and helpful asset finance broker success manager with a clear understanding of lender policies. You provide professional, short and clear responses for queries directly related to the users questions.',
                ],
            ],
            'inferenceConfig' => [
                'temperature' => $context->temperature ?? 0.2,
            ],
        ];

        return $request;
    }

    private function constructMessage(KnowledgeBaseRagContext $context): array
    {
        return [
            'role' => strtolower(Role::User->value),
            'content' => [
                [
                    'text' => $this->buildUserPrompt($context),
                ],
            ],
        ];
    }

    private function buildUserPrompt(KnowledgeBaseRagContext $context): string
    {
        $isFirstMessage = collect($context->conversationHistory)->isEmpty();

        return $isFirstMessage
            ? $this->renderInitialPrompt($context)
            : $this->renderConversationPrompt($context);
    }

    private function renderInitialPrompt(KnowledgeBaseRagContext $context): string
    {
        return view('prompts.initial-prompt', [
            'userInput' => $context->userQuery,
            'contextData' => $context->retrievalResults,
            'taskPrompt' => $context->taskPrompt,
        ])->render();
    }

    private function renderConversationPrompt(KnowledgeBaseRagContext $context): string
    {
        return view('prompts.conversation-prompt', [
            'userInput' => $context->userQuery,
            'contextData' => $context->retrievalResults,
        ])->render();
    }

    private function parseOutput(string $output): array
    {
        $str = Str::of($output);

        $scratchpad = '';
        $response = '';

        if ($str->containsAll(['<scratchpad>', '</scratchpad>'])) {
            $scratchpad = $str->between('<scratchpad>', '</scratchpad>')->trim()->toString();
        }

        if ($str->containsAll(['<response>', '</response>'])) {
            $response = $str->between('<response>', '</response>')->trim()->toString();
        }

        return [
            'scratchpad' => $scratchpad,
            'response' => $response,
        ];
    }
}

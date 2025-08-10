<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Actions\QueryKnowledgeBase;
use App\Insights\Actions\StreamAwsBedrockRetrieveAndGenerate;
use App\Insights\Enums\Role;
use App\Insights\Http\Requests\CreateInteractionMessageRequest;
use App\Models\Application\InsightsInteraction;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final readonly class CreateInteractionMessageController
{
    public function __invoke(
        InsightsInteraction $interaction,
        CreateInteractionMessageRequest $request,
        QueryKnowledgeBase $queryKnowledgeBase,
        StreamAwsBedrockRetrieveAndGenerate $streamAwsBedrockRetrieveAndGenerate,
    ): StreamedResponse {
        $userMessage = $interaction->messages()->create([
            'role' => Role::User,
            'content' => $request->input('content'),
        ]);

        return response()->stream(
            function () use ($interaction, $userMessage, $streamAwsBedrockRetrieveAndGenerate, $queryKnowledgeBase) {
                $result = $streamAwsBedrockRetrieveAndGenerate->__invoke(
                    $queryKnowledgeBase->__invoke($userMessage)
                );

                $interaction->messages()->create([
                    'role' => Role::Assistant,
                    'content' => implode('', $result->textChunks),
                    'response' => $result->messageChunks,
                ]);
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

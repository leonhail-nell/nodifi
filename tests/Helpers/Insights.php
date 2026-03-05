<?php

declare(strict_types=1);

namespace Tests\Helpers;

use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\MockHandler;
use Aws\Result;

function createStreamedResponse(string $response, string $id, ?string $interactionId = null, ?string $textId = null): string
{
    $messageMetadata = $interactionId ? ',"messageMetadata":{"interactionId":"'.$interactionId.'","rating":null}' : '';
    $textId ??= 'id_some_text_part_id';

    return <<<STREAMED
data: {"type":"start","messageId":"{$id}"{$messageMetadata}}

data: {"type":"text-start","id":"{$textId}"}

data: {"type":"text-delta","id":"{$textId}","delta":"{$response}"}

data: {"type":"text-end","id":"{$textId}"}

data: {"type":"finish"}

data: [DONE]


STREAMED;
}

function mockBedrockRetrieveAndConverseResponse(string $output): void
{
    $retrieveResults = [
        'retrievalResults' => [
            [
                'content' => [
                    'text' => 'Some relevant document content about motorcycle loans',
                ],
                'metadata' => [
                    'lender' => 'TestBank',
                    'facet_name' => 'Motorcycle Loans',
                    'source_id' => 123.0,
                    'facet_type' => 'loan_product',
                    'loan_type' => 'motorcycle',
                    'applicant_type' => 'individual',
                ],
                'score' => 0.95,
            ],
        ],
        'ResponseMetadata' => [
            'RequestId' => 'test-retrieve-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ];

    $agentClientHandler = new MockHandler([new Result($retrieveResults)]);

    $bedrockAgentClient = new BedrockAgentRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $agentClientHandler,
    ]);

    $chunks = [
        [
            'messageStart' => [
                'role' => 'assistant',
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => '<scratchpad>',
                ],
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => 'My thinking...',
                ],
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => '</scratchpad>',
                ],
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => '<response>',
                ],
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => $output,
                ],
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => '</response>',
                ],
            ],
        ],
        [
            'contentBlockStop' => [
                'contentBlockIndex' => 0,
            ],
        ],
        [
            'messageStop' => [
                'stopReason' => 'end_turn',
            ],
        ],
        [
            'metadata' => [
                'usage' => [
                    'inputTokens' => 150,
                    'outputTokens' => 75,
                ],
            ],
        ],
    ];

    $result = new Result([
        'stream' => $chunks,
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);

    $runtimeClientHandler = new MockHandler([$result]);

    $bedrockRuntimeClient = new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $runtimeClientHandler,
    ]);

    app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentClient);
    app()->instance('aws.streaming-bedrock-runtime-client', $bedrockRuntimeClient);
}

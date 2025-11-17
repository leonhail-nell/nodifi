<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Data\Responses\InteractionMessageMetadataData;
use App\Insights\Data\StreamAwsBedrockRetrieveAndGenerateResult;
use App\Insights\Protocol\Data\MessageFinish;
use App\Insights\Protocol\Data\MessageStart;
use App\Insights\Protocol\Data\Part;
use App\Insights\Protocol\Data\Terminate;
use App\Insights\Protocol\Data\TextDelta;
use App\Insights\Protocol\Data\TextEnd;
use App\Insights\Protocol\Data\TextStart;
use App\Models\Application\InsightsInteractionMessage;
use Illuminate\Support\Str;

final readonly class StreamAwsBedrockConverse
{
    public function __invoke(iterable $generator, InsightsInteractionMessage $message): StreamAwsBedrockRetrieveAndGenerateResult
    {
        $messageChunks = [];
        $textChunks = [];
        $scratchpadContent = '';
        $responseContent = '';
        $startedResponse = false;
        $inputTokens = 0;
        $outputTokens = 0;

        $buffer = '';
        $inScratchpad = false;
        $inResponse = false;

        $textId = Str::of('id_')
            ->append(Str::random(20))
            ->toString();

        foreach ($generator as $event) {
            $messageChunks[] = $event;

            if (isset($event['messageStart'])) {
                // Wait for response text before starting message to keep FE in loading state
            } elseif (isset($event['messageStop'])) {
                $this->write(new MessageFinish());
            } elseif (isset($event['contentBlockStop'])) {
                $this->write(new TextEnd($textId));
            } elseif (isset($event['contentBlockDelta'])) {
                $text = $event['contentBlockDelta']['delta']['text'] ?? '';
                $buffer .= $text;

                $parsed = $this->parseBuffer(
                    buffer: $buffer,
                    inScratchpad: $inScratchpad,
                    inResponse: $inResponse,
                    scratchpadContent: $scratchpadContent,
                    responseContent: $responseContent
                );

                if ($parsed['responseText'] !== '') {
                    if ($startedResponse === false) {
                        $this->write(new MessageStart($message->id, InteractionMessageMetadataData::fromInteractionMessage($message)));
                        $this->write(new TextStart($textId));
                        $startedResponse = true;
                    }

                    $textChunks[] = $parsed['responseText'];

                    $this->write(new TextDelta(
                        id: $textId,
                        delta: $parsed['responseText'],
                    ));
                }

                $buffer = $parsed['buffer'];
                $inScratchpad = $parsed['inScratchpad'];
                $inResponse = $parsed['inResponse'];
                $scratchpadContent = $parsed['scratchpadContent'];
                $responseContent = $parsed['responseContent'];
            } elseif (isset($event['metadata'])) {
                $inputTokens = $event['metadata']['usage']['inputTokens'] ?? 0;
                $outputTokens = $event['metadata']['usage']['outputTokens'] ?? 0;
            }
        }

        $this->write(new Terminate());

        return new StreamAwsBedrockRetrieveAndGenerateResult(
            messageChunks: $messageChunks,
            textChunks: $textChunks,
            inputTokens: $inputTokens,
            outputTokens: $outputTokens,
        );
    }

    /**
     * Parse the buffer to extract text from <response> tags and track <scratchpad> content.
     *
     * @param  string  $buffer  Current buffer content
     * @param  bool  $inScratchpad  Whether we're currently inside a scratchpad tag
     * @param  bool  $inResponse  Whether we're currently inside a response tag
     * @param  string  $scratchpadContent  Accumulated scratchpad content
     * @return array{buffer: string, inScratchpad: bool, inResponse: bool, responseText: string, scratchpadContent: string, responseContent: string}
     */
    private function parseBuffer(string $buffer, bool $inScratchpad, bool $inResponse, string $scratchpadContent, string $responseContent): array
    {
        $responseText = '';
        $processedUpTo = 0;

        // Process the buffer character by character looking for tags
        $len = strlen($buffer);
        $i = 0;

        while ($i < $len) {
            // Check for opening tags
            if ($buffer[$i] === '<') {
                // Try to match <scratchpad>
                if (! $inScratchpad && ! $inResponse && substr($buffer, $i, 12) === '<scratchpad>') {
                    $inScratchpad = true;
                    $i += 12;
                    $processedUpTo = $i;

                    continue;
                }

                // Try to match </scratchpad>
                if ($inScratchpad && substr($buffer, $i, 13) === '</scratchpad>') {
                    $inScratchpad = false;
                    $i += 13;
                    $processedUpTo = $i;

                    continue;
                }

                // Try to match <response>
                if (! $inScratchpad && ! $inResponse && substr($buffer, $i, 10) === '<response>') {
                    $inResponse = true;
                    $i += 10;
                    $processedUpTo = $i;

                    continue;
                }

                // Try to match </response>
                if ($inResponse && substr($buffer, $i, 11) === '</response>') {
                    $inResponse = false;
                    $i += 11;
                    $processedUpTo = $i;

                    continue;
                }

                // Check if we might have a partial tag at the end of buffer
                if ($i > $len - 13) {
                    // Might be a partial tag, keep in buffer
                    break;
                }
            }

            // If we're in response, collect the character
            if ($inResponse) {
                $responseText .= $buffer[$i];
                $responseContent .= $buffer[$i];
                $processedUpTo = $i + 1;
            }

            // If we're in scratchpad, collect the character
            if ($inScratchpad) {
                $scratchpadContent .= $buffer[$i];
                $processedUpTo = $i + 1;
            }

            // If we're outside both tags, just move forward
            if (! $inScratchpad && ! $inResponse) {
                $processedUpTo = $i + 1;
            }

            $i++;
        }

        // Keep unprocessed part of buffer (might contain partial tags)
        $remainingBuffer = substr($buffer, $processedUpTo);

        return [
            'buffer' => $remainingBuffer,
            'inScratchpad' => $inScratchpad,
            'inResponse' => $inResponse,
            'responseText' => $responseText,
            'scratchpadContent' => $scratchpadContent,
            'responseContent' => $responseContent,
        ];
    }

    private function flush(): void
    {
        if (ob_get_level() > 0) {
            ob_flush();
        }

        flush();
    }

    private function write(Part $part): void
    {
        if ($part instanceof Terminate) {
            echo 'data: [DONE]'.PHP_EOL.PHP_EOL;

            $this->flush();

            return;
        }

        echo 'data: '.json_encode($part).PHP_EOL.PHP_EOL;

        $this->flush();
    }
}

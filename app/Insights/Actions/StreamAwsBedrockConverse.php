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
        $startedText = false;
        $inputTokens = 0;
        $outputTokens = 0;

        $textId = Str::of('id_')
            ->append(Str::random(20))
            ->toString();

        foreach ($generator as $event) {
            $messageChunks[] = $event;

            if (isset($event['messageStart'])) {
                $this->write(new MessageStart($message->id, InteractionMessageMetadataData::fromInteractionMessage($message)));
            } elseif (isset($event['messageStop'])) {
                $this->write(new MessageFinish());
            } elseif (isset($event['contentBlockStop'])) {
                $this->write(new TextEnd($textId));
            } elseif (isset($event['contentBlockDelta'])) {
                if ($startedText === false) {
                    $this->write(new TextStart($textId));

                    $startedText = true;
                }

                $text = $event['contentBlockDelta']['delta']['text'] ?? '';

                $textChunks[] = $text;

                $this->write(new TextDelta(
                    id: $textId,
                    delta: $text,
                ));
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

    private function flush(): void
    {
        if (ob_get_level() > 0) {
            ob_flush();
        }

        flush();
    }

    private function write(Part $part): void
    {
        // Special case for terminating the stream
        if ($part instanceof Terminate) {
            echo 'data: [DONE]'.PHP_EOL.PHP_EOL;

            $this->flush();

            return;
        }

        echo 'data: '.json_encode($part).PHP_EOL.PHP_EOL;

        $this->flush();
    }
}

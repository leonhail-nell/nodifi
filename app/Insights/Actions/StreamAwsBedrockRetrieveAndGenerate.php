<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Data\StreamAwsBedrockRetrieveAndGenerateResult;
use App\Insights\Protocol\Data\MessageFinish;
use App\Insights\Protocol\Data\MessageStart;
use App\Insights\Protocol\Data\Part;
use App\Insights\Protocol\Data\Terminate;
use App\Insights\Protocol\Data\TextDelta;
use App\Insights\Protocol\Data\TextEnd;
use App\Insights\Protocol\Data\TextStart;
use Generator;
use Illuminate\Support\Str;

final readonly class StreamAwsBedrockRetrieveAndGenerate
{
    public function __invoke(Generator $generator): StreamAwsBedrockRetrieveAndGenerateResult
    {
        $messageChunks = [];
        $textChunks = [];

        $startedMessage = false;
        $startedText = false;

        $messageId = Str::of('message_')
            ->append(Str::random(20))
            ->toString();

        $textId = Str::of('id_')
            ->append(Str::random(20))
            ->toString();

        foreach ($generator as $event) {
            $messageChunks[] = $event;

            if (isset($event['output'])) {
                if ($startedMessage === false) {
                    $this->write(new MessageStart($messageId));

                    $startedMessage = true;
                }

                if ($startedText === false) {
                    $this->write(new TextStart($textId));

                    $startedText = true;
                }

                $text = $event['output']['text'] ?? '';

                $textChunks[] = $text;

                $this->write(new TextDelta(
                    id: $textId,
                    delta: $text,
                ));
            }
        }

        if ($startedText) {
            $this->write(new TextEnd($textId));
        }

        if ($startedMessage) {
            $this->write(new MessageFinish());
        }

        $this->write(new Terminate());

        return new StreamAwsBedrockRetrieveAndGenerateResult(
            $messageChunks,
            $textChunks,
        );
    }

    private function flush(): void
    {
        if (ob_get_level() > 0) {
            ob_flush();
        }

        flush();

        usleep(100_000);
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

<?php

declare(strict_types=1);

namespace App\Ai\Fake;

use Illuminate\Support\Str;
use Laravel\Ai\Responses\Data\Meta;
use Laravel\Ai\Responses\Data\Usage;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Streaming\Events\StreamEnd;
use Laravel\Ai\Streaming\Events\StreamStart;
use Laravel\Ai\Streaming\Events\TextDelta;

class FakeStreamableAgentResponse extends StreamableAgentResponse
{
    public static function withText(string $text): self
    {
        return new self(
            'mocked-'.Str::uuid(),
            function () use ($text) {
                yield new StreamStart('', '', '', 0, []);

                foreach (explode(' ', $text) as $word) {
                    usleep(50000);

                    yield new TextDelta('', '', "{$word} ", 0);
                }

                yield new StreamEnd('', '', new Usage(), 0);
            },
            new Meta(),
        );
    }
}

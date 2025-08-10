<?php

declare(strict_types=1);

namespace App\Insights\Data;

final readonly class StreamAwsBedrockRetrieveAndGenerateResult
{
    public function __construct(
        public array $messageChunks,
        public array $textChunks,
    ) {}
}

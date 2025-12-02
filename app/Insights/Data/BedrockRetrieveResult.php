<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Data;

final class BedrockRetrieveResult extends Data
{
    public function __construct(
        public string $text,
        public BedrockRetrieveResultMetadata $metadata,
        public float $score,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            text: $data['text'] ?? '',
            metadata: BedrockRetrieveResultMetadata::fromArray($data['metadata']),
            score: $data['score'],
        );
    }

    public static function fromBedrockResult(array $data): self
    {
        return new self(
            text: $data['content']['text'] ?? '',
            metadata: BedrockRetrieveResultMetadata::fromBedrockResult($data['metadata']),
            score: $data['score'],
        );
    }
}

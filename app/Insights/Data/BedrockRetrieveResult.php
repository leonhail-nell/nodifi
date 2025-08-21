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
            text: $data['content']['text'] ?? '',
            metadata: BedrockRetrieveResultMetadata::fromArray($data['metadata']),
            score: $data['score'],
        );
    }

    public static function toXmlString(self $result): string
    {
        return <<<XML
        <document id="{$result->metadata->sourceId}" score="{$result->score}">
        <content>
        {$result->text}
        </content>
        </document>

        XML;
    }
}

<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Data;

final class BedrockRetrieveResultContent extends Data
{
    public function __construct(
        public string $text,
        public string $type,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            text: $data['text'],
            type: $data['type'],
        );
    }
}

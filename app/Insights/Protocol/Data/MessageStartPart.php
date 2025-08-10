<?php

declare(strict_types=1);

namespace App\Insights\Protocol\Data;

use App\Insights\Protocol\Type;

final readonly class MessageStartPart extends Data
{
    public function __construct(
        public string $messageId,
    ) {
        parent::__construct(Type::MessageStart);
    }
}

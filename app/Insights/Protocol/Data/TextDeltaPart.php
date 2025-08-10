<?php

declare(strict_types=1);

namespace App\Insights\Protocol\Data;

use App\Insights\Protocol\Type;

final readonly class TextDeltaPart extends Data
{
    public function __construct(
        public string $id,
        public string $delta,
    ) {
        parent::__construct(Type::TextDelta);
    }
}

<?php

declare(strict_types=1);

namespace App\Insights\Protocol\Data;

use App\Insights\Protocol\Type;

final readonly class TextStartPart extends Data
{
    public function __construct(
        public string $id,
    ) {
        parent::__construct(Type::TextStart);
    }
}

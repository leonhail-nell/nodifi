<?php

declare(strict_types=1);

namespace App\Insights\Data;

use Spatie\LaravelData\Data;

class EvaluatorTurnData extends Data
{
    public function __construct(
        public ?int $turnNumber,
        public string $query,
        public string $expectedAnswer,
        public string $generatedResponse,
    ) {}
}

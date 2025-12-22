<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Insights\Enums\Evaluator;
use Spatie\LaravelData\Data;

class EvaluatorResultData extends Data
{
    public function __construct(
        public Evaluator $evaluator,
        public string $scoreName,
        public ?float $scoreValue,
        public ?string $generatedOutput = null,
    ) {}
}

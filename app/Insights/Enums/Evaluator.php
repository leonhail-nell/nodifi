<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use App\Insights\Contracts\EvaluatesExample;
use App\Insights\Evaluators\CountCorrectLendersEvaluator;
use App\Insights\Evaluators\CountIncorrectLendersEvaluator;

enum Evaluator: string
{
    case CountCorrectLenders = 'count-correct-lenders';

    case CountIncorrectLenders = 'count-incorrect-lenders';

    public function resolve(): EvaluatesExample
    {
        return match ($this) {
            self::CountCorrectLenders => app(CountCorrectLendersEvaluator::class),
            self::CountIncorrectLenders => app(CountIncorrectLendersEvaluator::class),
        };
    }
}

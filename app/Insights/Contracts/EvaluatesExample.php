<?php

declare(strict_types=1);

namespace App\Insights\Contracts;

use App\Insights\Data\EvaluatorResultData;
use App\Insights\Data\EvaluatorTurnData;
use Illuminate\Support\Collection;

interface EvaluatesExample
{
    /**
     * @param  Collection<int, EvaluatorTurnData>  $turns
     */
    public function evaluate(Collection $turns): EvaluatorResultData;
}

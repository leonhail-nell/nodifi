<?php

declare(strict_types=1);

namespace App\Insights\Enums;

use Str;

enum TraceStepType: string
{
    case UserQuery = 'UserQuery';

    case QueryDecomposition = 'QueryDecomposition';

    case Retrieval = 'Retrieval';

    case LlmGeneration = 'LlmGeneration';

    case FinalOutput = 'FinalOutput';

    case LaravelAgent = 'LaravelAgent';

    public function morphMapKey(string $suffix): string
    {
        return Str::of($this->value)
            ->snake()
            ->append('_'.$suffix)
            ->toString();
    }
}

<?php

declare(strict_types=1);

namespace App\Insights\Enums;

enum EvaluationRunStatus: string
{
    case Pending = 'pending';

    case ReadyForEvaluation = 'ready_for_evaluation';

    case Completed = 'completed';

    case Failed = 'failed';

    case PartialFailure = 'partial_failure';
}

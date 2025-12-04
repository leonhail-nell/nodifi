<?php

declare(strict_types=1);

namespace App\Insights\Contracts;

use App\Insights\Data\TraceInputData;
use App\Insights\Data\TraceOutputData;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use Closure;

interface TraceableAction
{
    public function __invoke(KnowledgeBaseRagContext $context, Closure $next): KnowledgeBaseRagContext;

    public function traceStepType(): TraceStepType;

    public function traceInputData(KnowledgeBaseRagContext $context): TraceInputData;

    public function traceOutputData(KnowledgeBaseRagContext $result): TraceOutputData;
}

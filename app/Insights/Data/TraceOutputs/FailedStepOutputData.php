<?php

declare(strict_types=1);

namespace App\Insights\Data\TraceOutputs;

use App\Insights\Data\TraceOutputData;
use Throwable;

class FailedStepOutputData extends TraceOutputData
{
    public function __construct(
        public string $errorMessage,
        public string $exceptionClass,
        public ?string $stackTrace = null,
    ) {}

    public static function fromException(Throwable $exception): self
    {
        return new self(
            errorMessage: $exception->getMessage(),
            exceptionClass: get_class($exception),
            stackTrace: $exception->getTraceAsString(),
        );
    }
}

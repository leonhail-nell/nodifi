<?php

declare(strict_types=1);

namespace App\Exceptions\Lenders;

use RuntimeException;
use Throwable;

final class LenderFlowException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 500,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public static function flowNotFound(string $applicationGuid, ?Throwable $previous = null): self
    {
        return new self("Lender flow not found for application '{$applicationGuid}'.", 404, $previous);
    }

    public static function resolutionFailed(string $reason, ?Throwable $previous = null): self
    {
        return new self("Lender flow resolution failed: {$reason}", 500, $previous);
    }
}

<?php

declare(strict_types=1);

namespace App\Exceptions\Lenders;

use RuntimeException;
use Throwable;

final class LenderSubmissionException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 500,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public static function submissionFailed(string $reason, ?Throwable $previous = null): self
    {
        return new self("Lender submission failed: {$reason}", 500, $previous);
    }

    public static function noLenderConfigured(?Throwable $previous = null): self
    {
        return new self('No lender is configured for this application.', 422, $previous);
    }
}

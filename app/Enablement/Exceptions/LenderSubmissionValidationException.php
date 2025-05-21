<?php

declare(strict_types=1);

namespace App\Enablement\Exceptions;

use RuntimeException;
use Throwable;

class LenderSubmissionValidationException extends RuntimeException
{
    public static function unableToPrepareSubmission(Throwable $previous): self
    {
        return new self(
            message: 'Application unable to be submitted, please submit a bug report and contact your broker support manager for assistance.',
            previous: $previous
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Enablement\Exceptions;

use Illuminate\Validation\ValidationException;

class LenderSubmissionValidationException extends ValidationException
{
    public static function unableToPrepareSubmission(): self
    {
        return self::withMessages([
            'submission' => 'Application unable to be submitted, please submit a bug report and contact your broker support manager for assistance.',
        ]);
    }
}

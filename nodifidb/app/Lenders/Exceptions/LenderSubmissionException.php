<?php

namespace App\Lenders\Exceptions;

use RuntimeException;

class LenderSubmissionException extends RuntimeException
{
    public static function unhandledLender(string $lender): static
    {
        return new static("The lender `{$lender}` has not been configured for submission.");
    }
}

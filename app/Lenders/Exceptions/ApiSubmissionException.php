<?php

declare(strict_types=1);

namespace App\Lenders\Exceptions;

use Exception;

class ApiSubmissionException extends Exception
{
    public static function noLenderSelected(): self
    {
        return new self('No lender set on the application');
    }

    public static function notSupported(string $lender): self
    {
        return new self("`{$lender}` does not support API submission");
    }
}

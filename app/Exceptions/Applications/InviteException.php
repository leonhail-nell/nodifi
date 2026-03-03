<?php

declare(strict_types=1);

namespace App\Exceptions\Applications;

use Throwable;

final class InviteException extends ApplicationException
{
    public static function validationFailed(string $message, ?Throwable $previous = null): self
    {
        return new self($message, 422, $previous);
    }

    public static function applicantNotFound(string $email, ?Throwable $previous = null): self
    {
        return new self("Applicant with email '{$email}' could not be found or created.", 404, $previous);
    }
}

<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals\Exceptions;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Throwable;

class IndividualException extends Exception
{
    public static function notFound(string $individualId, ?Throwable $previous = null): self
    {
        return new self(
            message: "Individual with ID {$individualId} not found",
            previous: $previous
        );
    }

    public static function unauthorised(string $individualId, ?Throwable $previous = null): AuthorizationException
    {
        return new AuthorizationException(
            message: "Not authorised to view individual with ID {$individualId}",
            previous: $previous
        );
    }

    public static function missingOwner(string $individualId, ?Throwable $previous = null): AuthorizationException
    {
        return new AuthorizationException(
            message: "Individual with ID {$individualId} has no configured owner",
            previous: $previous
        );
    }
}

<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm\Exceptions;

use App\ExternalApi\Crm\Exceptions\Concerns\HasPrevious;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Throwable;

abstract class CrmException extends Exception
{
    use HasPrevious;

    /**
     * Create a not found exception for the entity.
     */
    public static function notFound(string $id, ?Throwable $previous = null): static
    {
        /** @phpstan-ignore-next-line */
        return new static(static::entityName()." [{$id}] not found.", 0, $previous);
    }

    /**
     * Create an unauthorised exception for the entity.
     */
    public static function unauthorised(string $id, ?Throwable $previous = null): AuthorizationException
    {
        return new AuthorizationException('You are not authorised to view '.strtolower(static::entityName())." [{$id}].", 0, $previous);
    }

    /**
     * Create a missing owner exception for the entity.
     */
    public static function missingOwner(string $id, ?Throwable $previous = null): AuthorizationException
    {
        return new AuthorizationException(static::entityName()." [{$id}] has no assigned owner.", 0, $previous);
    }

    /**
     * Get the entity name for error messages.
     */
    abstract protected static function entityName(): string;
}

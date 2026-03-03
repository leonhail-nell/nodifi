<?php

declare(strict_types=1);

namespace App\Exceptions\Applications;

use Throwable;

final class CloneException extends ApplicationException
{
    public static function relationshipCloneFailed(Throwable $previous): self
    {
        return new self(
            "Relationship clone error: {$previous->getMessage()}",
            500,
            $previous
        );
    }
}

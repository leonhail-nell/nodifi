<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Exceptions;

use InvalidArgumentException;

class InvalidReferenceException extends InvalidArgumentException
{
    /**
     * @param  class-string<\App\Nodifi\Contracts\ReferencesEntity>  $entity
     */
    public static function missingReference(string $entity): self
    {
        $name = class_basename($entity);

        return new self("{$name} has no reference identifier.");
    }
}

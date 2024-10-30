<?php

declare(strict_types=1);

namespace App\Documents\Exceptions;

use RuntimeException;

final class DocumentVoiderException extends RuntimeException
{
    public static function noVoiderAvailable(): self
    {
        return new self('Unable to resolve this user type to a valid document voider');
    }

    public static function noReasonToVoid(string $document): self
    {
        return new self("{$document} document cannot be voided yet, there is no reason to do so");
    }

    public static function documentRecordDoesNotExist(string $document): self
    {
        return new self("The records for the {$document} document do not exist");
    }
}

<?php

declare(strict_types=1);

namespace App\Autograb\Exceptions;

use Exception;

class AutograbException extends Exception
{
    public static function failed(string $message = 'Autograb API request failed.'): self
    {
        return new self($message);
    }

    public static function tooManyVehicles(): self
    {
        return new self('Too many vehicles, you must refine your search with at least make, model, badge, series, year.');
    }
}

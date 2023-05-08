<?php

namespace App\Nodifi\GlassGuide\Exceptions;

use Exception;

class ClientException extends Exception
{
    public static function failed(): static
    {
        return new static('Failed to fetch Glass\'s Guide response.', 1);
    }
}

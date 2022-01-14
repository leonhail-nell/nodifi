<?php

namespace App\Nodifi\SimpleKyc\Exceptions;

use RuntimeException;

class LoginFailedException extends RuntimeException
{
    public static function invalidCredentials(string $message, int $code)
    {
        return new self($message, $code);
    }
}

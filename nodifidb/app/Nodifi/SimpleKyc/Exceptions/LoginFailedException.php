<?php

namespace App\Nodifi\SimpleKyc\Exceptions;

use RuntimeException;

class LoginFailedException extends RuntimeException
{
    public static function invalidCredentials(string $message)
    {
        return new self($message);
    }
}

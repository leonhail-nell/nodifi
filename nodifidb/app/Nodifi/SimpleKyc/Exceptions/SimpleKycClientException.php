<?php

namespace App\Nodifi\SimpleKyc\Exceptions;

use Illuminate\Support\Str;
use InvalidArgumentException;

class SimpleKycClientException extends InvalidArgumentException
{
    public const CODE_BAD_REQUEST = 400;

    public static function serverError(array $error, int $code)
    {
        return new self(data_get($error, 'description'), $code);
    }

    public static function fromResponse(array $error)
    {
        if (static::hasErrorDetails($error)) {
            return static::detailedError($error);
        }

        return static::simpleError($error);
    }

    protected static function hasErrorDetails($error): bool
    {
        return isset($error['details']);
    }

    protected static function detailedError(array $error): self
    {
        return new self(
            vsprintf('%s [%s]: %s. [Field: %s]', [
                data_get($error, 'errorId'),
                data_get($error, 'details.errorCode'),
                data_get($error, 'message'),
                data_get($error, 'details.field') ?: 'Unspecified',
            ]),
            (int) Str::after(data_get($error, 'errorId'), 'ERROR-')
        );
    }

    protected static function simpleError(array $error): self
    {
        $message = data_get($error, 'message');

        if (! blank($details = data_get($error, 'error_stack'))) {
            $message = sprintf('%s: %s', $message, implode(' ', $details));
        }

        return new self($message, self::CODE_BAD_REQUEST);
    }
}

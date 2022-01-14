<?php

namespace App\Nodifi\SimpleKyc\Exceptions;

use App\Nodifi\SimpleKyc\SimpleKycError;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SimpleKycClientException extends InvalidArgumentException
{
    public const CODE_BAD_REQUEST = 400;

    public const CODE_UNAUTHORISED = 401;

    public const ERROR_UNAUTHORISED = 'ERROR-401';

    public static function error(string $code): ?string
    {
        return SimpleKycError::fromCode($code);
    }

    public static function serverError(array $error, int $code)
    {
        return new self(data_get($error, 'description'), $code);
    }

    public static function fromResponse(array $error)
    {
        if (static::unauthorised($error)) {
            throw LoginFailedException::invalidCredentials(data_get($error, 'message'), self::CODE_UNAUTHORISED);
        }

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
        if (! static::error($code = data_get($error, 'details.errorCode'))) {
            return self::unhandledError($code, $error);
        }

        return new self(vsprintf('%s [%s]: %s [Field: %s]', [
            data_get($error, 'errorId'),
            $code,
            data_get($error, 'message'),
            data_get($error, 'details.field') ?: 'Unspecified',
        ]), (int) Str::after(data_get($error, 'errorId'), 'ERROR-'));
    }

    protected static function simpleError(array $error): self
    {
        $message = data_get($error, 'message');

        if (! blank($details = data_get($error, 'error_stack'))) {
            $message = sprintf('%s: %s', $message, implode(' ', $details));
        }

        return new self($message, self::CODE_BAD_REQUEST);
    }

    protected static function unhandledError(string $code, array $error): self
    {
        if (blank($message = data_get($error, 'details.issue'))) {
            $message = data_get($error, 'message');
        }

        return new self(sprintf('Unhandled error `%s`: %s', $code, $message));
    }

    public static function unauthorised(array $error): bool
    {
        foreach (['response', 'statusCode'] as $key) {
            if (data_get($error, $key) === self::CODE_UNAUTHORISED) {
                return true;
            }
        }

        if (data_get($error, 'errorId') === self::ERROR_UNAUTHORISED) {
            return true;
        }

        return false;
    }
}

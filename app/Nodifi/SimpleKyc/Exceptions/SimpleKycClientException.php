<?php

namespace App\Nodifi\SimpleKyc\Exceptions;

use App\Nodifi\SimpleKyc\SimpleKycError;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SimpleKycClientException extends InvalidArgumentException
{
    public function __construct(string $message = '', int $code = 0, private $errorCode = '')
    {
        parent::__construct($message, $code);
    }

    public static function error(string $code): ?string
    {
        return SimpleKycError::fromCode($code);
    }

    public static function serverError(array $error, int $code = SimpleKycError::CODE_SERVER_ERROR)
    {
        if (static::hasErrorDetails($error)) {
            return new self(data_get($error, 'details.issue'), static::code($error));
        }

        return new self(
            data_get($error, 'description') ?: data_get($error, 'message') ?: 'An unknown error has occured.',
            $code,
        );
    }

    public static function fromResponse(array $error)
    {
        if (static::unauthorised($error)) {
            throw LoginFailedException::invalidCredentials(
                data_get($error, 'message'),
                SimpleKycError::CODE_UNAUTHORISED
            );
        }

        if (static::hasErrorDetails($error)) {
            return static::detailedError($error);
        }

        return static::simpleError($error);
    }

    public static function notFound(array $error): bool
    {
        return SimpleKycError::isNotFound($error);
    }

    public static function unauthorised(array $error): bool
    {
        return SimpleKycError::isUnauthorised($error);
    }

    public static function code(array $error): int
    {
        if (static::unauthorised($error)) {
            return SimpleKycError::CODE_UNAUTHORISED;
        }

        if (static::notFound($error)) {
            return SimpleKycError::CODE_NOT_FOUND;
        }

        if ($errorId = data_get($error, 'errorId')) {
            return (int) Str::after($errorId, 'ERROR-');
        }

        return SimpleKycError::CODE_BAD_REQUEST;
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
        ]), static::code($error), $code);
    }

    protected static function simpleError(array $error): self
    {
        $message = data_get($error, 'message');

        if (! blank($details = data_get($error, 'error_stack'))) {
            $message = sprintf('%s: %s', $message, implode(' ', $details));
        }

        return new self($message, static::code($error));
    }

    protected static function unhandledError(string $code, array $error): self
    {
        if (blank($message = data_get($error, 'details.issue'))) {
            $message = data_get($error, 'message');
        }

        return new self(sprintf('Unhandled error `%s`: %s', $code, $message));
    }

    public function isIncompleteApplication(): bool
    {
        return $this->errorCode === SimpleKycError::ERROR_INCOMPLETE;
    }
}

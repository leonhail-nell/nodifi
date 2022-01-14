<?php

namespace App\Nodifi\SimpleKyc;

use InvalidArgumentException;

class SimpleKycError
{
    public const CODE_BAD_REQUEST = 400;

    public const CODE_UNAUTHORISED = 401;

    public const CODE_NOT_FOUND = 404;

    public const CODE_SERVER_ERROR = 500;

    public const ERROR_UNAUTHORISED = 'ERROR-401';

    public const ERROR_NOT_FOUND = 'SK-400-4';

    protected array $errors = [
        'SK-400-1' => 'Invalid format. Please check your input and try again.',
        'SK-400-2' => 'Invalid type parameter. Valid options are `entity` and `individual`.',
        'SK-400-3' => '',
        'SK-400-4' => 'The application does not exist.',
        'SK-400-5' => 'Business number, company number, or `Other` are required.',
        'SK-400-6' => '',
        'SK-400-7' => 'Business number is not valid.',
        'SK-400-8' => 'Company number is not valid.',
        'SK-400-9' => 'Could not create new application.',
        'SK-400-10' => 'Bad request. Please check your input and try again.',
        'SK-400-11' => 'Could not create new application.',
        'SK-400-12' => 'The application has no previous request.',
        'SK-400-13' => 'Missing parameter. Please check your request and try again.',
        'SK-400-14' => 'The `applicationId` parameter is required.',
        'SK-400-15' => 'The report is not ready yet.',
        'SK-400-24' => 'Invalid format. The `applicationId` parameter must be at least 19 characters.',
        'SK-400-26' => 'The application status is incomplete.',
        'SK-401-1' => 'User access rejected. Please check your token.',
        'SK-403-2' => 'Forbidden.',
    ];

    protected string $code;

    protected function __construct(string $code)
    {
        if (! array_key_exists($code, $this->errors)) {
            throw new InvalidArgumentException("Error code `{$code}` is unknown.");
        }

        $this->code = $code;
    }

    public static function isUnauthorised(array $error): bool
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

    public static function isNotFound(array $error): bool
    {
        return data_get($error, 'details.errorCode') === self::ERROR_NOT_FOUND;
    }

    public static function fromCode(string $code): self
    {
        return new self($code);
    }

    public function code(): string
    {
        return $this->code;
    }

    public function __toString()
    {
        return $this->errors[$this->code];
    }
}

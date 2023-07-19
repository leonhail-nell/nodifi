<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Exceptions;

use App\Lenders\Integrations\Macquarie\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Sammyjo20\Saloon\Http\SaloonResponse;

class AuthenticationException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Macquarie authenticate request was not successful',
            $response,
        );
    }

    public static function unableToAuthenticate(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Unable to get access_token from Macquarie',
            $response,
        );
    }
}

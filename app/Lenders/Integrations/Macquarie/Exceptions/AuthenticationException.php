<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Exceptions;

use App\Lenders\Integrations\Macquarie\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Saloon\Http\Response;

class AuthenticationException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(Response $response): self
    {
        return static::fromResponse(
            'Macquarie authenticate request was not successful',
            $response,
        );
    }

    public static function unableToAuthenticate(?Response $response): self
    {
        return static::fromResponse(
            'Unable to get access_token from Macquarie',
            $response,
        );
    }
}

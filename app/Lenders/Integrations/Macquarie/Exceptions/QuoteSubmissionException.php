<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Exceptions;

use App\Lenders\Integrations\Macquarie\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Saloon\Contracts\Response;

class QuoteSubmissionException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(Response $response): static
    {
        return static::fromResponse(
            'Macquarie submit quote request was not successful',
            $response,
        );
    }

    public static function unableToQuote(Response $response): static
    {
        return static::fromResponse(
            'Unable to submit Macquarie quote',
            $response,
        );
    }
}

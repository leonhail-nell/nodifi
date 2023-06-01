<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Exceptions;

use App\Lenders\Integrations\MoneyPlace\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Sammyjo20\Saloon\Http\SaloonResponse;

class QuoteSubmissionException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Money Place submit quote request was not successful',
            $response,
        );
    }

    public static function unableToQuote(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Unable to submit Money Place quote',
            $response,
        );
    }
}

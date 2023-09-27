<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Exceptions;

use App\Lenders\Integrations\FinanceOne\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Saloon\Contracts\Response;

class DocumentSubmissionException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(Response $response): static
    {
        return static::fromResponse(
            'Finance One submit document request was not successful',
            $response,
        );
    }

    public static function unableToSubmitDocuments(Response $response): static
    {
        return static::fromResponse(
            'Unable to submit Finance One document',
            $response,
        );
    }
}

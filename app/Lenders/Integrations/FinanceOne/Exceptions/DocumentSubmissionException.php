<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Exceptions;

use App\Lenders\Integrations\FinanceOne\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Sammyjo20\Saloon\Http\SaloonResponse;

class DocumentSubmissionException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Finance One submit document request was not successful',
            $response,
        );
    }

    public static function unableToSubmitDocuments(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Unable to submit Finance One document',
            $response,
        );
    }
}

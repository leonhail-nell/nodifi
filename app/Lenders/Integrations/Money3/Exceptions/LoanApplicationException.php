<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Exceptions;

use App\Lenders\Integrations\Wisr\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Sammyjo20\Saloon\Http\SaloonResponse;

class LoanApplicationException extends Exception
{
    use HasResponseExceptions;

    public static function missingLoanId(): static
    {
        return new static('Unable to submit a loan application. `loanId` is blank.');
    }

    public static function missingFile(): static
    {
        return new static('Unable to submit a loan application. No file has been uploaded.');
    }

    public static function unableToSubmitLoanApplication(SaloonResponse $response): static
    {
        return static::fromResponse(
            "Unable to submit Money 3 loan application: {$response->json('title')}",
            $response,
        );
    }

    public static function unableToUploadDocument(SaloonResponse $response): static
    {
        return static::fromResponse(
            "Unable to submit Money 3 document for application: {$response->json('title')}",
            $response,
        );
    }
}

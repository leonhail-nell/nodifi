<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Exceptions;

use App\Lenders\Integrations\Wisr\Exceptions\Concerns\HasResponseExceptions;
use RuntimeException;
use Sammyjo20\Saloon\Http\SaloonResponse;

class LoanApplicationException extends RuntimeException
{
    use HasResponseExceptions;

    public static function missingWisrApplicationId(): static
    {
        return new static('Unable to draft a loan application. `wisrApplicationId` is blank.');
    }

    public static function missingWisrOfferId(): static
    {
        return new static('Unable to draft a loan application. `wisrOfferId` is blank.');
    }

    public static function submissionFailed(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Wisr loan application was unsuccessful',
            $response,
        );
    }

    public static function unableToCheckStatus(SaloonResponse $response): static
    {
        dump($response->json());

        return static::fromResponse(
            'Unable to check Wisr loan application status',
            $response
        );
    }

    public static function unableToDraftLoanApplication(SaloonResponse $response): static
    {
        return static::fromResponse(
            "Unable to draft Wisr loan application: {$response->json('title')}",
            $response,
        );
    }

    public static function loanApplicationStatusOutcomeTimedOut(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Timed out waiting to obtain a Wisr loan application status outcome',
            $response,
        );
    }
}

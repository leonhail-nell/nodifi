<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Exceptions;

use App\Lenders\Integrations\Wisr\Exceptions\Concerns\HasResponseExceptions;
use RuntimeException;
use Saloon\Http\Response;

class LoanApplicationException extends RuntimeException
{
    use HasResponseExceptions;

    public static function missingWisrApplicationId(): self
    {
        return new self('Unable to draft a loan application. `wisrApplicationId` is blank.');
    }

    public static function missingWisrOfferId(): self
    {
        return new self('Unable to draft a loan application. `wisrOfferId` is blank.');
    }

    public static function submissionFailed(?Response $response): self
    {
        if (is_null($response)) {
            return static::noResponse('Wisr loan application was unsuccessful');
        }

        return static::fromResponse(
            'Wisr loan application was unsuccessful',
            $response,
        );
    }

    public static function unableToCheckStatus(Response $response): self
    {
        return static::fromResponse(
            'Unable to check Wisr loan application status',
            $response
        );
    }

    public static function unableToDraftLoanApplication(?Response $response): self
    {
        if (is_null($response)) {
            return static::noResponse('Unable to draft Wisr loan application');
        }

        return static::fromResponse(
            "Unable to draft Wisr loan application: {$response->json('title')}",
            $response,
        );
    }

    public static function loanApplicationStatusOutcomeTimedOut(?Response $response): self
    {
        return static::fromResponse(
            'Timed out waiting to obtain a Wisr loan application status outcome',
            $response,
        );
    }
}

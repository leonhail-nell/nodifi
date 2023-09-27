<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Exceptions;

use App\Lenders\Integrations\Wisr\Exceptions\Concerns\HasResponseExceptions;
use RuntimeException;
use Saloon\Contracts\Response;

class RateEstimateException extends RuntimeException
{
    use HasResponseExceptions;

    public static function applicationNotAllowed(Response $response): static
    {
        return static::fromResponse(
            'Wisr application not permitted to proceed without lender intervention',
            $response,
        );
    }

    public static function rateEstimateOutcomeTimedOut(Response $response): static
    {
        return static::fromResponse(
            'Timed out waiting to obtain a Wisr rate estimate outcome',
            $response,
        );
    }

    public static function stillProcessing(): static
    {
        return new static('Wisr application not yet ready to provide rate estimate status');
    }

    public static function submissionFailed(Response $response): static
    {
        return static::fromResponse(
            'Wisr rate estimate request was not successful',
            $response,
        );
    }

    public static function unableToStart(Response $response): static
    {
        return static::fromResponse(
            'Unable to start Wisr rate estimate',
            $response,
        );
    }

    public static function missingWisrApplicationId(): static
    {
        return new static('Unable to check rate estimate status. `wisrApplicationId` is blank.');
    }
}

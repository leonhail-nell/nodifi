<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Exceptions;

use App\Lenders\Integrations\MoneyPlace\Exceptions\Concerns\HasResponseExceptions;
use RuntimeException;
use Sammyjo20\Saloon\Http\SaloonResponse;

class EstimateOfferException extends RuntimeException
{
    use HasResponseExceptions;

    public static function submissionFailed(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Money Place estimate offer request was not successful',
            $response,
        );
    }

    public static function unableToEstimate(SaloonResponse $response): static
    {
        return static::fromResponse(
            'Unable to estimate Money Place offer',
            $response,
        );
    }

    public static function noOffer(SaloonResponse $response): static
    {
        $mainError = $response->json('contributing_factors')
            ? 'contributing_factors: '.json_encode($response->json('contributing_factors'))
            : $response->json('result');

        return static::fromResponse(
            'Unable to estimate Money Place offer: '.$mainError,
            $response,
        );
    }
}

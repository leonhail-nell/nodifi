<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Exceptions;

use App\Lenders\Integrations\MoneyPlace\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Saloon\Http\Response;

class EstimateOfferException extends Exception
{
    use HasResponseExceptions;

    public static function submissionFailed(Response $response): self
    {
        return static::fromResponse(
            'Money Place estimate offer request was not successful',
            $response,
        );
    }

    public static function unableToEstimate(?Response $response): self
    {
        return static::fromResponse(
            'Unable to estimate Money Place offer',
            $response,
        );
    }

    public static function noOffer(?Response $response): self
    {
        if (is_null($response)) {
            return static::noResponse('Money Place no offer');
        }

        $mainError = $response->json('contributing_factors')
            ? 'contributing_factors: '.implode(', ', $response->json('contributing_factors') ?: [])
            : $response->json('result');

        return static::fromResponse(
            'Money Place no offer: '.$mainError,
            $response,
        );
    }

    public static function invalidEstimateStatus(?Response $response): self
    {
        if (is_null($response)) {
            return static::noResponse('Money Place Invalid Estimate Status');
        }

        $mainError = $response->json('contributing_factors')
            ? 'contributing_factors: '.implode(', ', $response->json('contributing_factors') ?: [])
            : $response->json('result');

        return static::fromResponse(
            'Money Place Invalid Estimate Status: '.$mainError,
            $response,
        );
    }

    public static function missingEstimateId(): self
    {
        return new static('Unable reprocess estimate. `estimateId` is blank.');
    }
}

<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication\Exceptions;

use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class FillApplicationHttpException extends HttpException
{
    public const FAILED = 1;

    public const FAILED_LOGIN = 2;

    public const MISSING_LOAN = 3;

    public const NOT_COMMERCIAL_COMPANY = 4;

    public const DATA_UNAVAILABLE = 5;

    public static function applicationMissingLoan(): static
    {
        return new static(
            statusCode: Response::HTTP_BAD_REQUEST,
            message: 'Can only fill roles for applications with a loan.',
            code: static::MISSING_LOAN
        );
    }

    public static function applicationNotCommercialCompany(): static
    {
        return new static(
            statusCode: Response::HTTP_BAD_REQUEST,
            message: 'Can only fill roles for commercial company applications.',
            code: static::NOT_COMMERCIAL_COMPANY
        );
    }

    public static function failed(?Throwable $previous = null): static
    {
        return new static(
            statusCode: Response::HTTP_BAD_REQUEST,
            message: 'Failed to fill application.',
            previous: $previous,
            code: static::FAILED
        );
    }

    public static function dataUnavailable(): static
    {
        return new static(
            statusCode: Response::HTTP_BAD_REQUEST,
            message: 'Cannot fill application as the requested data is unavailable.',
            code: static::DATA_UNAVAILABLE
        );
    }

    public static function failedLogin(?Throwable $previous = null): static
    {
        return new static(
            statusCode: Response::HTTP_BAD_REQUEST,
            message: 'Failed to log in to external provider. Your credentials may be incorrect',
            previous: $previous,
            code: static::FAILED_LOGIN
        );
    }
}

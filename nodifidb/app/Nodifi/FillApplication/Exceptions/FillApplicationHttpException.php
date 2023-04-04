<?php

declare(strict_types=1);

namespace App\Nodifi\FillApplication\Exceptions;

use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class FillApplicationHttpException extends HttpException
{
    public const LOAN_MISSING = 'Can only fill roles for applications with a loan.';

    public const NOT_COMMERCIAL_COMPANY = 'Can only fill roles for commercial company applications.';

    public const FAILED = 'Failed to fill application.';

    public const DATA_UNAVAILABLE = 'Cannot fill application as the requested data is unavailable.';

    public const LOGIN_FAILED = 'Failed to log in to external provider. Your credentials may be incorrect';

    public static function applicationMissingLoan(): static
    {
        return new static(Response::HTTP_BAD_REQUEST, static::LOAN_MISSING);
    }

    public static function applicationNotCommercialCompany(): static
    {
        return new static(Response::HTTP_BAD_REQUEST, static::NOT_COMMERCIAL_COMPANY);
    }

    public static function failed(Throwable $previous = null): static
    {
        return new static(Response::HTTP_BAD_REQUEST, static::FAILED, $previous);
    }

    public static function dataUnavailable(): static
    {
        return new static(Response::HTTP_BAD_REQUEST, static::DATA_UNAVAILABLE);
    }

    public static function failedLogin(Throwable $previous = null): static
    {
        return new static(Response::HTTP_BAD_REQUEST, static::LOGIN_FAILED, $previous);
    }
}

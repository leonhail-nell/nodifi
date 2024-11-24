<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class MyCRMUserException extends HttpException
{
    public static function userNotProvisioned(): self
    {
        return new self(
            statusCode: Response::HTTP_UNAUTHORIZED,
            message: 'Your account is not subscribed to Nodifi. Please contact MyCRM support to assist in enabling these services.'
        );
    }
}

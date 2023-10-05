<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Exceptions;

use App\Nodifi\Abr\AbrError;
use Illuminate\Http\Response;
use InvalidArgumentException;

class AbrClientException extends InvalidArgumentException
{
    public static function serverError(string $error, int $code = AbrError::CODE_SERVER_ERROR)
    {
        if (AbrError::isUnprocessabelContent($error)) {
            return new self($error, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return new self($error ?: $error ?: 'An unknown error has occured.', $code);
    }
}

<?php

declare(strict_types=1);

namespace App\Equifax\Exceptions;

use Illuminate\Support\Arr;
use InvalidArgumentException;

class ScoreSeekerClientException extends InvalidArgumentException
{
    public static function invalidRequest(array $error = [], int $code = 400)
    {
        return new self(Arr::get($error, 'soapenv:Fault.faultstring') ?: 'Invalid request', $code);
    }

    public static function notFound(array $error = [], int $code = 404)
    {
        return new self(Arr::get($error, 'vs:response.vs:general-messages.vs:message._value') ?: 'Score not found', $code);
    }

    public static function unsupportedScorecardId(array $error = [], int $code = 400)
    {
        return new self(Arr::get($error, 'vs:response.vs:errors.vs:error.vs:detail') ?: 'Selected scorecard is not supported', $code);
    }
}

<?php

declare(strict_types=1);

namespace App\Equifax\Exceptions;

use Illuminate\Support\Arr;
use InvalidArgumentException;
use Throwable;

class EquifaxClientException extends InvalidArgumentException
{
    protected string $response;

    public function __construct(
        string $message,
        int $code,
        string $response,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);

        $this->response = $response;
    }

    public function getResponse(): string
    {
        return $this->response;
    }

    public static function invalidRequest(array $error, int $code, string $response)
    {
        return new self(
            message: Arr::get($error, 'soapenv:Fault.faultstring') ?: 'Invalid request',
            code: $code,
            response: $response,
        );
    }

    public static function notFound(array $error, int $code, string $response)
    {
        return new self(
            message: Arr::get($error, 'vs:response.vs:general-messages.vs:message._value') ?: 'Score not found',
            code: $code,
            response: $response,
        );
    }

    public static function unsupportedScorecardId(array $error, int $code, string $response)
    {
        return new self(
            message: Arr::get($error, 'vs:response.vs:errors.vs:error.vs:detail') ?: 'Selected scorecard is not supported',
            code: $code,
            response: $response,
        );
    }

    public static function bannedFile(array $error, int $code, string $response)
    {
        if (filled($reportedDate = Arr::get($error, 'vs:response.vs:product-data.vs:file-ban-report.vs:reported-date'))) {
            $message = "Selected file is banned. Reported at {$reportedDate}";
        }

        return new self(
            message: $message ?? 'Selected file is banned',
            code: $code,
            response: $response,
        );
    }
}

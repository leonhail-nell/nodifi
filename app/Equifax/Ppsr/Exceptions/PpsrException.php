<?php

declare(strict_types=1);

namespace App\Equifax\Ppsr\Exceptions;

use App\Equifax\Enums\PpsrError;
use Illuminate\Support\Arr;
use InvalidArgumentException;
use Throwable;

class PpsrException extends InvalidArgumentException
{
    protected string $response;

    public function __construct(
        string $message,
        int $code,
        ?Throwable $previous = null,
        string $response = '',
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
        $message = match (true) {
            ! empty($message = Arr::get($error, 'env:Fault.Detail.ns11:VedaValidationFaultDetail.ns11:additionalDetails')) => $message,
            ! empty($message = Arr::get($error, 'env:Fault.Detail.ns11:VedaValidationFaultDetail.ns11:message')) => $message,
            default => PpsrError::InvalidRequest->value
        };

        return new self(
            message: $message,
            code: $code,
            response: $response,
        );
    }
}

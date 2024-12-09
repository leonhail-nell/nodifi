<?php

declare(strict_types=1);

namespace App\Equifax\Exceptions;

use Illuminate\Support\Arr;
use InvalidArgumentException;
use Throwable;

class CompanyFileCurrentException extends InvalidArgumentException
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

    public static function invalidRequest(array $error, int $code, string $response)
    {
        return new self(
            message: Arr::get($error, 'company-file-current-response.error.detail') ?: 'Invalid request',
            code: $code,
            response: $response,
        );
    }

    public static function unauthorized(array $error, int $code, string $response)
    {
        return new self(
            message: Arr::get($error, 'soapenv:Fault.soapenv:Detail.l7:policyResult._attributes.status') ?: 'Authentication Failed',
            code: $code,
            response: $response,
        );
    }

    public function getResponse(): string
    {
        return $this->response;
    }
}

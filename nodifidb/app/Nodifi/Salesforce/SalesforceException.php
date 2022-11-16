<?php

namespace App\Nodifi\Salesforce;

use Exception;
use Symfony\Component\HttpKernel\Exception\HttpException;

class SalesforceException extends Exception
{
    /** Default HTTP code */
    const HTTP_CODE_BAD_REQUEST = 400;

    const HTTP_CODE_FORBIDDEN = 403;

    const HTTP_CODE_NOT_ACCEPTABLE = 406;

    const HTTP_CODE_CONFLICT = 409;

    const HTTP_CODE_UNSUPPORTED_MEDIA_TYPE = 415;

    private $errorMessage;

    private $httpCode;

    public function __construct($errorMessage, $httpCode = self::HTTP_CODE_BAD_REQUEST)
    {
        $this->httpCode = $httpCode;
        $this->errorMessage = $errorMessage;
    }

    public function getHttpCode(): int
    {
        return $this->httpCode;
    }

    /**
     * Prepare Salesforce exception.
     */
    public function prepareSalesforceException(SalesforceException $e): HttpException
    {
        return new HttpException($this->getHttpCode(), $this->errorMessage, $e);
    }

    /**
     * @throws SalesforceException
     */
    public function throwException(SalesforceException $exception): void
    {
        throw $exception;
    }
}

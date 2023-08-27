<?php

namespace App\Nodifi\Salesforce;

use App\Models\Application\Application;
use Exception;
use Symfony\Component\HttpKernel\Exception\HttpException;

class SalesforceException extends Exception
{
    /** Default HTTP code */
    const HTTP_CODE_BAD_REQUEST = 400;

    const HTTP_CODE_FORBIDDEN = 403;

    const HTTP_CODE_NOT_FOUND = 404;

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

    public static function relationshipNotFound(): self
    {
        return new static('Salesforce relationship not found for user.', static::HTTP_CODE_NOT_FOUND);
    }

    public static function unableToUpdateLead(string $reason, string $lead, Application $application): self
    {
        return new static("Unable to update Salesforce Lead record {$lead} for application {$application->guid}. Reason: {$reason}");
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

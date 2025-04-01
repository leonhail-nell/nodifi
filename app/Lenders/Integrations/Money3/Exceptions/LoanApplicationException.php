<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Exceptions;

use App\Lenders\Integrations\Money3\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Saloon\Http\Response;

class LoanApplicationException extends Exception
{
    use HasResponseExceptions;

    public function __construct(protected array $errorData, $code = 400)
    {
        parent::__construct(json_encode($errorData) ?: 'Money 3 submission was unsuccessful', $code);
    }

    public static function missingLoanId(): self
    {
        return new self(['Unable to submit a loan application. `loanId` is blank.']);
    }

    public static function missingFile(): self
    {
        return new self(['Unable to submit a loan application. No file has been uploaded.']);
    }

    public static function unableToSubmitLoanApplication(?Response $response): self
    {
        if (is_null($response)) {
            return static::noResponse('Unable to submit Money 3 loan application');
        }

        return static::fromResponse(
            "Unable to submit Money 3 loan application: {$response->json('title')}",
            $response,
        );
    }

    public static function unableToUploadDocument(Response $response): self
    {
        return static::fromResponse(
            "Unable to submit Money 3 document for application: {$response->json('title')}",
            $response,
        );
    }

    public function getErrorData(): array
    {
        return $this->errorData;
    }
}

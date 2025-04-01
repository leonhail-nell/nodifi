<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Exceptions;

use App\Lenders\Integrations\FinanceOne\Exceptions\Concerns\HasResponseExceptions;
use Exception;
use Saloon\Http\Response;

class DocumentSubmissionException extends Exception
{
    use HasResponseExceptions;

    public function __construct(protected array $errorData, $code = 400)
    {
        parent::__construct(json_encode($errorData) ?: 'Finance One submission was unsuccessful', $code);
    }

    public static function submissionFailed(Response $response): self
    {
        return static::fromResponse(
            'Finance One submit document request was not successful',
            $response,
        );
    }

    public static function unableToSubmitDocuments(?Response $response): self
    {
        return static::fromResponse(
            'Unable to submit Finance One document',
            $response,
        );
    }

    public function getErrorData(): array
    {
        return $this->errorData;
    }
}

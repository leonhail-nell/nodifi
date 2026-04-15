<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Actions\ApplicationSubmission;

use App\Lenders\Integrations\FinanceOne\Actions\ApplicationSubmission;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Response\Document;
use App\Lenders\Integrations\FinanceOne\Exceptions\DocumentSubmissionException;
use App\Lenders\Integrations\FinanceOne\Requests\SubmitDocumentRequest;
use Illuminate\Support\Facades\Log;

final class SubmitDocument extends ApplicationSubmission
{
    public function execute(): void
    {
        $this->makeRequest();
    }

    private function makeRequest(): void
    {
        /** @var Document */
        $response = $this->traveler->sendRequest(
            SubmitDocumentRequest::make($this->traveler->getLenderSubmission())
        );

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when estimating offer with Macquarie', [
                'reference' => $error?->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error?->json('title'),
                'errors' => $error?->json('errors'),
            ]);

            throw DocumentSubmissionException::unableToSubmitDocuments($error);
        }

        $this->traveler->setFinanceOneDocumentId($response->documentId);
    }
}

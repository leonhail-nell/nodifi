<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
use App\Lenders\Integrations\Macquarie\Exceptions\QuoteSubmissionException;
use App\Lenders\Integrations\Macquarie\Requests\SubmitQuoteRequest;
use Illuminate\Support\Facades\Log;

final class SubmitQuote extends ApplicationSubmission
{
    public function execute(): void
    {
        /** @var Quote */
        $response = $this->traveler->sendRequest(
            SubmitQuoteRequest::make($this->traveler->getLenderSubmission(), $this->traveler->getMacquarieAccessTokenId())
        );

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when quoting to Macquarie', [
                'message' => $error?->json('errors')[0]['message'],
                'errors' => $error?->json('errors'),
            ]);

            throw QuoteSubmissionException::unableToQuote($error);
        }

        $this->traveler->setMacquarieQuote($response);
    }
}

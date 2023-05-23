<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\Exceptions\QuoteSubmissionException;
use App\Lenders\Integrations\MoneyPlace\Requests\SubmitQuoteRequest;
use Illuminate\Support\Facades\Log;

final class SubmitQuoteApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\QuoteSubmissionException
     */
    public function execute(): void
    {
        $this->makeRequest();
    }

    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\QuoteSubmissionException
     */
    private function makeRequest(): void
    {
        $this->traveler->sendRequest(
            SubmitQuoteRequest::make($this->traveler->getApplication())
        );

        if (($error = $this->traveler->getLastResponse())->failed()) {
            Log::error('Validation errors encountered when submiting quote with Money Place', [
                'reference' => $error->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error->json('title'),
                'errors' => $error->json('errors'),
            ]);

            throw QuoteSubmissionException::unableToQuote($this->traveler->getLastResponse());
        }
    }
}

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
        $this->traveler->sendRequest(
            SubmitQuoteRequest::make($this->traveler->getLenderSubmission())
        );

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when submiting quote with Money Place', [
                'reference' => $error?->json('id'),
                'errors' => $error?->json('errors'),
            ]);

            throw QuoteSubmissionException::unableToQuote($error);
        }
    }
}

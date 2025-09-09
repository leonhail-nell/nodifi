<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use App\Lenders\Integrations\Wisr\Requests\DraftLoanApplicationRequest;
use Illuminate\Support\Facades\Log;

final class DraftLoanApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    public function execute(): void
    {
        $this->makeRequest();
    }

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    public function ensureValidAction(): self
    {
        if (blank($this->traveler->getWisrApplicationId())) {
            throw LoanApplicationException::missingWisrApplicationId();
        }

        if (blank($this->traveler->getWisrOfferId())) {
            throw LoanApplicationException::missingWisrOfferId();
        }

        return $this;
    }

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    private function makeRequest(): void
    {
        $this->traveler->sendRequest(
            DraftLoanApplicationRequest::make(
                $this->traveler->getLenderSubmission(),
                $this->traveler->getWisrApplicationId(),
                $this->traveler->getWisrOfferId(),
            )
        );

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when drafting application with Wisr', [
                'reference' => $error?->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error?->json('title'),
                'errors' => $error?->json('errors'),
            ]);

            throw LoanApplicationException::unableToDraftLoanApplication($error);
        }
    }
}

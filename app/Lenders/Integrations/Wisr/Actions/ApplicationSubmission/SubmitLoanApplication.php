<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Wisr\Enum\LoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use App\Lenders\Integrations\Wisr\Requests\SubmitLoanApplicationRequest;
use Illuminate\Support\Facades\Log;

final class SubmitLoanApplication extends ApplicationSubmission
{
    protected LoanApplicationStatus $status;

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    public function execute(): void
    {
        $this->makeRequest();

        // Wisr recommends waiting 10 sec which allows them time to fetch the bureau data
        // and carry out the initial automated processing of the submitted application.
        usleep($this->config->get('services.wisr.settings.submit_loan.sleep') * $this->sleepBase);
    }

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    public function ensureValidAction(): self
    {
        if (blank($this->traveler->getWisrApplicationId())) {
            throw LoanApplicationException::missingWisrApplicationId();
        }

        return $this;
    }

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    private function makeRequest(): void
    {
        $this->traveler->sendRequest(
            SubmitLoanApplicationRequest::make(
                $this->traveler->getLenderSubmission(),
                $this->traveler->getWisrApplicationId()
            )
        );

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when submitting application to Wisr', [
                'reference' => $error?->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error?->json('title'),
                'errors' => $error?->json('errors'),
            ]);

            throw LoanApplicationException::submissionFailed($error);
        }
    }
}

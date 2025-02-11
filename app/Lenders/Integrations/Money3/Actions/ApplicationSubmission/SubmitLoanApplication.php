<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException;
use App\Lenders\Integrations\Money3\Requests\SubmitApplicationRequest;
use Illuminate\Support\Facades\Log;

final class SubmitLoanApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException
     */
    public function execute(): void
    {
        $this->makeRequest();
    }

    /**
     * @throws \App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException
     */
    private function makeRequest(): void
    {
        /** @var \App\Lenders\Integrations\Money3\DataTransferObjects\Response\SubmitLoanApplication */
        $response = $this->traveler->sendRequest(
            SubmitApplicationRequest::make(
                $this->traveler->getLenderSubmission()
            )
        );

        if (($error = $this->traveler->getLastResponse())?->failed() || ! empty($response->errors)) {
            Log::error('Validation errors encountered when submitting application to Money 3', [
                'reference' => $error?->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error?->json('title'),
                'errors' => $error?->json('errors'),
            ]);

            throw LoanApplicationException::unableToSubmitLoanApplication($error);
        }

        if ($loanId = ($response->loanId)) {
            $this->traveler->setLoanId($loanId);
        }
    }
}

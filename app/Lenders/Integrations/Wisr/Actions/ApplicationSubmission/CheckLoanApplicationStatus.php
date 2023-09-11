<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Wisr\Enum\LoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use App\Lenders\Integrations\Wisr\Requests\CheckLoanApplicationStatusRequest;
use Illuminate\Support\Facades\Date;

final class CheckLoanApplicationStatus extends ApplicationSubmission
{
    protected LoanApplicationStatus $status;

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException
     */
    public function execute(): void
    {
        $this->status = LoanApplicationStatus::saving();

        // Wisr recommends retrying for no more than 60 seconds
        $timeout = Date::now()->addSeconds($this->config->get('services.wisr.settings.check_loan_application.timeout'));

        do {
            $this->makeRequest();

            if ($this->status->isFailure()) {
                throw LoanApplicationException::submissionFailed($this->traveler->getLastResponse());
            }

            // The loan application has not yet received a definitive response
            if ($this->status->equals(LoanApplicationStatus::saving())) {
                // Wisr recommends poll them every 1 sec
                usleep((int) $this->config->get('services.wisr.settings.check_loan_application.sleep') * $this->sleepBase);
            }
        } while ($this->status->equals(LoanApplicationStatus::saving()) && $timeout->isFuture());

        if ($this->status->isNotDefinitive() && $timeout->isPast()) {
            throw LoanApplicationException::loanApplicationStatusOutcomeTimedOut($this->traveler->getLastResponse());
        }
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

    private function makeRequest(): void
    {
        /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckLoanApplicationStatus */
        $response = $this->traveler->sendRequest(
            CheckLoanApplicationStatusRequest::make(
                $this->traveler->getLenderSubmission(),
                $this->traveler->getWisrApplicationId()
            )
        );

        $this->status = $response?->status ?: LoanApplicationStatus::saving();
    }
}

<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimate\IndicativeQuote;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimateStatus as CheckRateEstimateStatusResponse;
use App\Lenders\Integrations\Wisr\Enum\RateEstimateStatus;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use App\Lenders\Integrations\Wisr\Requests\CheckRateEstimateStatusRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;

final class CheckRateEstimateStatus extends ApplicationSubmission
{
    protected RateEstimateStatus $status;

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException
     */
    public function execute(): void
    {
        $this->status = RateEstimateStatus::rateEstimatePending();

        // Wisr recommends retrying for no more than 60 seconds
        $timeout = Date::now()->addSeconds($this->config->get('services.wisr.settings.check_rate_estimate.timeout'));

        do {
            $response = $this->makeRequest();

            if ($this->status->isFailure()) {
                throw RateEstimateException::submissionFailed($this->traveler->getLastResponse());
            }

            // The rate estimate has not yet received a definitive response
            if ($this->status->equals(RateEstimateStatus::rateEstimatePending())) {
                // Wisr recommend waiting 0.5s between rate estimate status requests
                usleep((int) $this->config->get('services.wisr.settings.check_rate_estimate.sleep') * $this->sleepBase);
            }

            if ($offerId = $this->getApplicableOffer($response)) {
                $this->traveler->setWisrOfferId($offerId);
            }
        } while ($this->status->isNotDefinitive() && $timeout->isFuture());

        if ($this->status->isNotDefinitive() && $timeout->isPast()) {
            throw RateEstimateException::rateEstimateOutcomeTimedOut($this->traveler->getLastResponse());
        }
    }

    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException
     */
    public function ensureValidAction(): self
    {
        if (blank($this->traveler->getWisrApplicationId())) {
            throw RateEstimateException::missingWisrApplicationId();
        }

        return $this;
    }

    /**
     * @param  \App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler  $this->traveler
     */
    protected function getApplicableOffer(
        CheckRateEstimateStatusResponse $response,
    ): ?string {
        if (! $this->status->isSuccess()) {
            return null;
        }

        if (! $response->allowApplication) {
            throw RateEstimateException::applicationNotAllowed($this->traveler->getLastResponse());
        }

        return collect($response->rateEstimate->indicativeQuotes)
            ->last(function (IndicativeQuote $quote) {
                return $quote->term <= $this->traveler->getApplication()->loan->lender_submission_fields->termYears();
            })->id ?? null;
    }

    private function makeRequest(): CheckRateEstimateStatusResponse
    {
        /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimateStatus */
        $response = retry(3, function () {
            $response = $this->traveler->sendRequest(
                CheckRateEstimateStatusRequest::make(
                    $this->traveler->getLenderSubmission(),
                    $this->traveler->getWisrApplicationId()
                )
            );

            if ($this->traveler->getLastResponse()?->status() === Response::HTTP_NOT_FOUND) {
                throw RateEstimateException::stillProcessing();
            }

            return $response;
        }, sleepMilliseconds: 1000);

        $this->status = $response?->status ?: RateEstimateStatus::rateEstimatePending();

        return $response;
    }
}

<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use App\Lenders\Integrations\Wisr\Requests\RequestRateEstimateRequest;

final class RequestRateEstimate extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException
     */
    public function execute(): void
    {
        /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Response\StartLoanApplication */
        $response = $this->traveler->sendRequest(
            RequestRateEstimateRequest::make($this->traveler->getApplication())
        );

        if ($this->traveler->getLastResponse()->failed()) {
            throw RateEstimateException::unableToStart($this->traveler->getLastResponse());
        }

        $this->traveler->setWisrApplicationId($response->wisrApplicationId);

        // Wisr recommends waiting 5 sec, providing them enough time to fetch bureau Access Seeker data.
        usleep($this->config->get('services.wisr.settings.request_rate_estimate.sleep') * $this->sleepBase);
    }
}

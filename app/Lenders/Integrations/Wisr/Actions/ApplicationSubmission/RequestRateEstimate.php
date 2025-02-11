<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use App\Lenders\Integrations\Wisr\Requests\RequestRateEstimateRequest;
use Illuminate\Support\Facades\Log;

final class RequestRateEstimate extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException
     */
    public function execute(): void
    {
        /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Response\StartLoanApplication */
        $response = $this->traveler->sendRequest(
            RequestRateEstimateRequest::make($this->traveler->getLenderSubmission())
        );

        $error = $this->traveler->getLastResponse();

        if (is_null($error) || $error->failed()) {
            Log::error('Validation errors encountered when starting rate estimate with Wisr', [
                'reference' => $error?->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error?->json('title'),
                'errors' => $error?->json('errors'),
            ]);

            throw RateEstimateException::unableToStart($error);
        }

        $this->traveler->setWisrApplicationId($response->wisrApplicationId);

        // Wisr recommends waiting 5 sec, providing them enough time to fetch bureau Access Seeker data.
        usleep($this->config->get('services.wisr.settings.request_rate_estimate.sleep') * $this->sleepBase);
    }
}

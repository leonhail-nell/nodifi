<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication as EstimateOfferApplicationResponse;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use App\Lenders\Integrations\MoneyPlace\Requests\EstimateOfferApplication as EstimateOfferApplicationRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final class EstimateOfferApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException
     */
    public function execute(): void
    {
        $this->makeRequest();
    }

    protected function getEstimateId(EstimateOfferApplicationResponse $response): string
    {
        if ($response->success) {
            $this->saveEstimateId($estimateId = $response->result->id);

            return Cache::remember(
                "moneyplace.estimate.email:{$response->request->email}",
                Date::now()->addDays(30),
                fn () => $estimateId
            );
        }

        $errorResponse = $this->traveler->getLastResponse();

        if (is_string($errors = $errorResponse->json('errors'))) {
            $applicantEmail = $this->traveler->getApplication()->primaryApplicant()->email;

            if (Str::contains($errors, 'Customer has already received a rate estimate')
                && filled($estimateId = (string) Cache::get("moneyplace.estimate.email:{$applicantEmail}"))
            ) {
                $this->saveEstimateId($estimateId);

                return $estimateId;
            }
        }

        Log::error('Validation errors encountered when estimating offer with Money Place', [
            'reference' => $errorResponse->json('id'), // Not to be confused with our internal trace ID
            'errors' => $errors,
        ]);

        throw EstimateOfferException::noOffer($errorResponse);
    }

    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException
     */
    private function makeRequest(): void
    {
        if (is_null($estimateId = $this->traveler->getApplication()->lender->moneyPlace->estimateId)) {
            /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication */
            $response = $this->traveler->sendRequest(
                EstimateOfferApplicationRequest::make($this->traveler->getLenderSubmission())
            );

            if (($error = $this->traveler->getLastResponse())->failed()) {
                Log::error('Validation errors encountered when estimating offer with Money Place', [
                    'reference' => $error->json('id'), // Not to be confused with our internal trace ID
                    'errors' => $error->json('errors'),
                ]);

                throw EstimateOfferException::unableToEstimate($this->traveler->getLastResponse());
            }

            $estimateId = $this->getEstimateId($response);
        }

        $this->traveler->setMoneyPlaceApplicationId($estimateId);
    }

    private function saveEstimateId(string $estimateId): void
    {
        $this->traveler->getApplication()->update([
            'lender' => [
                'moneyPlace' => [
                    'estimateId' => $estimateId,
                ],
            ],
        ]);
    }
}

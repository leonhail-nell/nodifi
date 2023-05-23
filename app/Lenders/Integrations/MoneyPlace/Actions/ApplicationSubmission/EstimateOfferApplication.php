<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication as EstimateOfferApplicationResponse;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use App\Lenders\Integrations\MoneyPlace\Requests\EstimateOfferApplication as EstimateOfferApplicationRequest;
use Illuminate\Support\Facades\Log;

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
        if (! $response->success) {
            $error = $this->traveler->getLastResponse();
            Log::error('Validation errors encountered when estimating offer with Money Place', [
                'reference' => $error->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error->json('title'),
                'errors' => $error->json('errors'),
            ]);

            throw EstimateOfferException::noOffer($error);
        }

        return $response->result->id;
    }

    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException
     */
    private function makeRequest(): void
    {
        /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication */
        $response = $this->traveler->sendRequest(
            EstimateOfferApplicationRequest::make($this->traveler->getApplication())
        );

        if (($error = $this->traveler->getLastResponse())->failed()) {
            Log::error('Validation errors encountered when estimating offer with Money Place', [
                'reference' => $error->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error->json('title'),
                'errors' => $error->json('errors'),
            ]);

            throw EstimateOfferException::unableToEstimate($this->traveler->getLastResponse());
        }

        $this->traveler->setMoneyPlaceApplicationId($this->getEstimateId($response));
    }
}

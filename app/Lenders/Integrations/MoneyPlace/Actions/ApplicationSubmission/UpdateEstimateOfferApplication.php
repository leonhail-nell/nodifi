<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use App\Lenders\Integrations\MoneyPlace\Requests\UpdateEstimateOfferApplication as UpdateEstimateOfferApplicationRequest;
use Illuminate\Support\Facades\Log;

final class UpdateEstimateOfferApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\EstimateOfferException
     */
    public function ensureValidAction(): self
    {
        if (blank($this->traveler->getMoneyPlaceApplicationId())) {
            throw EstimateOfferException::missingEstimateId();
        }

        return $this;
    }

    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException
     */
    public function execute(): void
    {
        /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateOfferApplication */
        $response = $this->traveler->sendRequest(
            UpdateEstimateOfferApplicationRequest::make(
                $this->traveler->getLenderSubmission(),
                $this->traveler->getMoneyPlaceApplicationId()
            )
        );

        if (($error = $this->traveler->getLastResponse())->failed()) {
            Log::error('Validation errors encountered when estimating offer with Money Place', [
                'reference' => $error->json('id'),
                'errors' => $error->json('errors'),
            ]);

            throw EstimateOfferException::unableToEstimate($this->traveler->getLastResponse());
        }

        if (! $response->success) {
            $error = $this->traveler->getLastResponse();

            Log::error('Validation errors encountered when estimating offer with Money Place', [
                'reference' => $error->json('id'),
                'errors' => $error->json('errors'),
            ]);

            throw EstimateOfferException::invalidEstimateStatus($error);
        }

    }
}

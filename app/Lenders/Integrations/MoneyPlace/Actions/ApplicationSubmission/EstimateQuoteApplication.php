<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use App\Lenders\Integrations\MoneyPlace\Requests\EstimateQuoteApplication as EstimateQuoteApplicationRequest;
use Illuminate\Support\Facades\Log;

final class EstimateQuoteApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException
     */
    public function execute(): void
    {

        /** @var \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateQuoteApplication */
        $response = $this->traveler->sendRequest(
            EstimateQuoteApplicationRequest::make($this->traveler->getApplication())
        );

        if (($error = $this->traveler->getLastResponse())->failed()) {
            Log::error('Validation errors encountered when estimating offer with Money Place', [
                'reference' => $error->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error->json('title'),
                'errors' => $error->json('errors'),
            ]);

            throw EstimateOfferException::unableToEstimate($this->traveler->getLastResponse());
        }

        if ($id = $response->result->id) {
            $this->traveler->setMoneyPlaceApplicationId($id);
        }
    }
}

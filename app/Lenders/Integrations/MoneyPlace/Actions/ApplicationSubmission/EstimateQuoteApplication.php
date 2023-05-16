<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\Requests\EstimateQuoteApplication as EstimateQuoteApplicationRequest;

final class EstimateQuoteApplication extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException
     */
    public function execute(): void
    {

        $response = $this->traveler->sendRequest(
            EstimateQuoteApplicationRequest::make($this->traveler->getApplication())
        );

        $this->traveler->setMoneyPlaceApplicationId('sample-id');

        // if ($id = $response->result->id) {
        //     $this->traveler->setMoneyPlaceApplicationId('sample-id');
        // }
    }
}

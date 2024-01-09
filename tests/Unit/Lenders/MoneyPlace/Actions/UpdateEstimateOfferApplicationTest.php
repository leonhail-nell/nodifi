<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\UpdateEstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('handles successful estimate offer application', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/successful-update-estimate-offer-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->traveler->setMoneyPlaceApplicationId('84084a63-1f60-48ac-a08f-7aa429931484');

    $this->invokeAction(UpdateEstimateOfferApplication::class);

    expect($this->traveler->getMoneyPlaceApplicationId())->toBe('84084a63-1f60-48ac-a08f-7aa429931484');
});

it('handles invalid estimate status', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/successful-failed-invalid-estimate-status'),
            Response::HTTP_OK
        ),
    ]);

    $this->traveler->setMoneyPlaceApplicationId('84084a63-1f60-48ac-a08f-7aa429931484');

    $this->expectException(EstimateOfferException::class);
    $this->expectExceptionMessageMatches('/Money Place Invalid Estimate Status/');

    $this->invokeAction(UpdateEstimateOfferApplication::class);
});

it('handles a failed estimate offer', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/failed-validation-error-estimate-offer-response'),
            Response::HTTP_BAD_REQUEST
        ),
    ]);

    $this->traveler->setMoneyPlaceApplicationId('84084a63-1f60-48ac-a08f-7aa429931484');

    $this->expectException(EstimateOfferException::class);
    $this->expectExceptionMessageMatches('/Unable to estimate Money Place offer/');

    $this->invokeAction(UpdateEstimateOfferApplication::class);
});

it('handles missing estimate id', function () {
    Saloon::fake([
        MockResponse::make(
            [],
            Response::HTTP_BAD_REQUEST
        ),
    ]);

    $this->expectException(EstimateOfferException::class);
    $this->expectExceptionMessageMatches('/Unable reprocess estimate. `estimateId` is blank./');

    $this->invokeAction(UpdateEstimateOfferApplication::class);
});

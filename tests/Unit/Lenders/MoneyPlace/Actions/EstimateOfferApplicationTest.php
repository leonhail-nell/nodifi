<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\EstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('handles successful estimate offer application', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/successful-estimate-offer-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->invokeAction(EstimateOfferApplication::class);

    expect($this->traveler->getMoneyPlaceApplicationId())->toBe('84084a63-1f60-48ac-a08f-7aa429931484');
    expect(Cache::has('moneyplace.estimate.email:vianca.aquinok@nodifi.com.au'))->toBeTrue();
    expect($this->traveler->getApplication()->lender->moneyPlace->estimateId)->toBe('84084a63-1f60-48ac-a08f-7aa429931484');
});

it('should received cache when reprocessing estimate offer', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/successful-failed-no-offer-customer-already-has-rate-estimate-response'),
            Response::HTTP_OK
        ),
    ]);

    Cache::add("moneyplace.estimate.email:{$this->traveler->getApplication()->primaryApplicant()->email}", 'reprocess-estimate-id');

    $this->invokeAction(EstimateOfferApplication::class);

    expect($this->traveler->getMoneyPlaceApplicationId())->toBe('reprocess-estimate-id');
    expect($this->traveler->getApplication()->lender->moneyPlace->estimateId)->toBe('reprocess-estimate-id');
});

it('handles no offer', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/successful-failed-no-offer-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->expectException(EstimateOfferException::class);
    $this->expectExceptionMessageMatches('/Money Place no offer/');

    $this->invokeAction(EstimateOfferApplication::class);
});

it('handles a failed estimate offer', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/failed-validation-error-estimate-offer-response'),
            Response::HTTP_BAD_REQUEST
        ),
    ]);

    $this->expectException(EstimateOfferException::class);
    $this->expectExceptionMessageMatches('/Unable to estimate Money Place offer/');

    $this->invokeAction(EstimateOfferApplication::class);
});

it('will pass through when estimate id is provided', function () {
    Saloon::fake([
        MockResponse::make(
            [],
            Response::HTTP_OK
        ),
    ]);

    $this->traveler->getApplication()->update([
        'lender' => [
            'moneyPlace' => [
                'estimateId' => 'pass-through-estimate-id',
            ],
        ],
    ]);

    $this->invokeAction(EstimateOfferApplication::class);

    expect($this->traveler->getMoneyPlaceApplicationId())->toBe('pass-through-estimate-id');
});

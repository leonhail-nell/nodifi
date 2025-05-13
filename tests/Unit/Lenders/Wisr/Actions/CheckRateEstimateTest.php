<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckRateEstimateStatus;
use App\Lenders\Integrations\Wisr\Enum\RateEstimateStatus;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Slow', 'Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles a successful rate estimate status check', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/successful-check-rate-estimate-response'),
            Response::HTTP_ACCEPTED
        ),
    ]);

    $this->traveler->setWisrApplicationId('successful-wisr-application-id');

    $this->invokeAction(CheckRateEstimateStatus::class);

    expect($this->traveler->getWisrOfferId())->toBe('030e25ad-0873-4981-9a72-da2f194e21db');
});

it('handles a pending rate estimate reaching timeout', function () {
    Carbon::setTestNow('2023-02-10 12:36:00');

    $pending = MockResponse::make(
        $this->fixture('payloads/lender-integrations/wisr/pending-check-rate-estimate-response'),
        Response::HTTP_OK
    );

    Saloon::fake([
        fn () => tap($pending, fn () => Carbon::setTestNow(Date::now()->addSeconds(59))),
        fn () => tap($pending, fn () => Carbon::setTestNow(Date::now()->addSeconds(2))),
    ]);

    $this->traveler->setWisrApplicationId('pending-wisr-application-id');

    $this->expectException(RateEstimateException::class);
    $this->expectExceptionMessageMatches('/Timed out waiting/');

    $this->invokeAction(CheckRateEstimateStatus::class);
});

it('handles no record rate estimate', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/no-record-check-rate-estimate-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->traveler->setWisrApplicationId('no-record-wisr-application-id');

    $this->invokeAction(CheckRateEstimateStatus::class);

    expect($this->traveler->getWisrOfferId())->toBe('90bd0c38-e5a9-411d-bff1-6513ddb4b5e9');
});

it('handles declined rate estimate', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/declined-check-rate-estimate-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->traveler->setWisrApplicationId('declined-wisr-application-id');

    $this->expectException(RateEstimateException::class);
    $this->expectExceptionMessageMatches('/Wisr rate estimate request was not successful/');

    $this->invokeAction(CheckRateEstimateStatus::class);
});

it('handles missing wisr application id', function () {
    $this->expectException(RateEstimateException::class);
    $this->expectExceptionMessageMatches('/`wisrApplicationId` is blank/');

    $this->traveler->setWisrApplicationId('');

    $this->invokeAction(CheckRateEstimateStatus::class);
});

it('handles not found for check rate estimate status', function () {
    Saloon::fake([
        MockResponse::make(status: Response::HTTP_NOT_FOUND),
        MockResponse::make(status: Response::HTTP_NOT_FOUND),
        MockResponse::make(status: Response::HTTP_NOT_FOUND),
    ]);

    $this->traveler->setWisrApplicationId('wisr-application-not-found');

    $this->expectException(RateEstimateException::class);
    $this->expectExceptionMessageMatches('/Wisr application not yet ready/');

    $this->invokeAction(CheckRateEstimateStatus::class);
});

it('handles not found for check rate estimate status then success', function () {
    Saloon::fake([
        // Initial request to rate estimate status returns not found
        MockResponse::make(status: Response::HTTP_NOT_FOUND),

        // Subsequent request is successful
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/wisr/successful-check-rate-estimate-response'),
            Response::HTTP_ACCEPTED
        ),
    ]);

    $this->traveler->setWisrApplicationId('successful-wisr-application-id');

    $this->invokeAction(CheckRateEstimateStatus::class);

    expect($this->traveler->getWisrOfferId())->toBe('030e25ad-0873-4981-9a72-da2f194e21db');
});

it('handles rate estimate validation error', function () {
    Saloon::fake([
        // Initial request to rate estimate status returns not found
        MockResponse::make(
            body: [
                'wisrApplicationId' => '',
                'status' => RateEstimateStatus::rateEstimateValidationError()->value,
                'allowApplication' => false,
                'description' => '', // Wisr don't (at the time of writing) return a description
            ],
            status: Response::HTTP_OK),
    ]);

    $this->traveler->setWisrApplicationId('unsuccessful-wisr-application-id');

    $this->invokeAction(CheckRateEstimateStatus::class);

    expect($this->traveler->getWisrOfferId())->toBeNull();
})->throws(RateEstimateException::class, '{"message":"Wisr rate estimate request was not successful: `200` - RateEstimateValidationError ","errors":{"submission":["Additional context not available"]}}');

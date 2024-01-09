<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\RequestRateEstimate;
use App\Lenders\Integrations\Wisr\Exceptions\RateEstimateException;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles successful rate estimate request', function () {
    Saloon::fake([
        MockResponse::make([
            'wisrApplicationId' => 'successful-wisr-application-id',
        ], Response::HTTP_ACCEPTED),
    ]);

    $this->invokeAction(RequestRateEstimate::class);

    expect($this->traveler->getWisrApplicationId())->toBe('successful-wisr-application-id');
});

it('handles rate estimate request failure', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_BAD_REQUEST),
    ]);

    $this->expectException(RateEstimateException::class);
    $this->expectExceptionMessageMatches('/Unable to start Wisr rate estimate:/');

    $this->invokeAction(RequestRateEstimate::class);
});

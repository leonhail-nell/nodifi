<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles successful submit loan application', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_ACCEPTED),
    ]);

    $this->traveler->setWisrApplicationId('successful-submit-loan-wisr-application-id');
    $this->traveler->setWisrOfferId('successful-submit-loan-wisr-offer-id');

    $this->invokeAction(SubmitLoanApplication::class);

    expect($this->traveler->getLastResponse()->dto())->toBeNull();
});

it('handles missing wisr application id', function () {
    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/`wisrApplicationId` is blank/');

    $this->invokeAction(SubmitLoanApplication::class);
});

it('handles a failed submit loan application', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_BAD_REQUEST),
    ]);

    $this->traveler->setWisrApplicationId('failed-wisr-application-id');

    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/^Wisr loan application was unsuccessful/');

    $this->invokeAction(SubmitLoanApplication::class);
});

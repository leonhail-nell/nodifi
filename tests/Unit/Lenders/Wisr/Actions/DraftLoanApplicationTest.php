<?php

declare(strict_types=1);

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\DraftLoanApplication;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Wisr', 'Lenders-Wisr-Actions');

it('handles successful draft loan application', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_ACCEPTED),
    ]);

    $this->traveler->setWisrApplicationId('successful-draft-loan-wisr-application-id');
    $this->traveler->setWisrOfferId('successful-draft-loan-wisr-offer-id');

    $this->invokeAction(DraftLoanApplication::class);

    expect($this->traveler->getLastResponse()->dto())->toBeNull();
});

it('handles missing wisr application id', function () {
    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/`wisrApplicationId` is blank/');

    $this->invokeAction(DraftLoanApplication::class);
});

it('handles missing wisr offer id', function () {
    $this->traveler->setWisrApplicationId('wisr-application-id');

    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/`wisrOfferId` is blank/');

    $this->invokeAction(DraftLoanApplication::class);
});

it('handles a failed draft loan application', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_BAD_REQUEST),
    ]);

    $this->traveler->setWisrApplicationId('failed-draft-loan-wisr-application-id');
    $this->traveler->setWisrOfferId('failed-draft-loan-wisr-offer-id');

    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/^Unable to draft Wisr loan application:/');

    $this->invokeAction(DraftLoanApplication::class);
});

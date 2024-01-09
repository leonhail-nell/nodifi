<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\Unit\Lenders\Money3\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders-Money3-ActualSubmission');

it('handles successful loan submit application', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_ACCEPTED),
    ]);

    $this->traveler->setLoanId(12345);

    $this->invokeAction(SubmitLoanApplication::class);

    expect($this->traveler->getLoanId())->toBe(12345);
});

it('handles a failed draft loan application', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_BAD_REQUEST),
    ]);

    $this->traveler->setLoanId(12345);

    $this->expectException(LoanApplicationException::class);
    $this->expectExceptionMessageMatches('/^Unable to submit Money 3 loan application:/');

    $this->invokeAction(SubmitLoanApplication::class);
});

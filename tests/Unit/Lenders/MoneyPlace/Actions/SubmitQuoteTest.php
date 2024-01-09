<?php

declare(strict_types=1);

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\SubmitQuoteApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\QuoteSubmissionException;
use Illuminate\Http\Response;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-MoneyPlace', 'Lenders-MoneyPlace-Actions');

it('handles a successful submit quote', function () {
    Saloon::fake([
        MockResponse::make(
            $this->fixture('payloads/lender-integrations/money-place/successful-submit-quote-response'),
            Response::HTTP_OK
        ),
    ]);

    $this->invokeAction(SubmitQuoteApplication::class);

    expect($this->traveler->getLastResponse()->failed())->toBeFalse();
});

it('handles submit quote failure', function () {
    Saloon::fake([
        MockResponse::make([], Response::HTTP_BAD_REQUEST),
    ]);

    $this->expectException(QuoteSubmissionException::class);
    $this->expectExceptionMessageMatches('/Unable to submit Money Place quote:/');

    $this->invokeAction(SubmitQuoteApplication::class);
});

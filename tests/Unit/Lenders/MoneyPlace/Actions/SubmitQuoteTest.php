<?php

namespace Tests\Unit\Lenders\MoneyPlace\Actions;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\SubmitQuoteApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\QuoteSubmissionException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\Unit\Lenders\MoneyPlace\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-MoneyPlace
 * @group Lenders-MoneyPlace-Actions
 */
final class SubmitQuoteTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_a_successful_submit_quote(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/successful-submit-quote-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->invokeAction(SubmitQuoteApplication::class);

        $this->assertFalse($this->traveler->getLastResponse()->failed());
    }

    /** @test */
    public function it_handles_submit_quote_failure(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_BAD_REQUEST),
        ]);

        $this->expectException(QuoteSubmissionException::class);
        $this->expectExceptionMessageMatches('/Unable to submit Money Place quote:/');

        $this->invokeAction(SubmitQuoteApplication::class);
    }
}

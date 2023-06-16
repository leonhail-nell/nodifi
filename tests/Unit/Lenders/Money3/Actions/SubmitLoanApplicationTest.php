<?php

namespace Tests\Unit\Lenders\Money3\Actions;

use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Saloon;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders-Money3-ActualSubmission
 */
final class SubmitLoanApplicationTest extends ApplicationSubmissionTest
{
    /** @test */
    public function it_handles_successful_loan_submit_application(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_ACCEPTED),
        ]);

        $this->traveler->setLoanId(12345);

        $this->invokeAction(SubmitLoanApplication::class);

        $this->assertSame(12345, $this->traveler->getLoanId());
    }

    /** @test */
    public function it_handles_a_failed_draft_loan_application(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_BAD_REQUEST),
        ]);

        $this->traveler->setLoanId(12345);

        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/^Unable to submit Money 3 loan application:/');

        $this->invokeAction(SubmitLoanApplication::class);
    }
}

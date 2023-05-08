<?php

namespace Tests\Unit\Lenders\Wisr\Actions;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Facades\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Actions
 */
final class SubmitLoanApplicationTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_successful_submit_loan_application(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_ACCEPTED),
        ]);

        $this->traveler->setWisrApplicationId('successful-submit-loan-wisr-application-id');
        $this->traveler->setWisrOfferId('successful-submit-loan-wisr-offer-id');

        $this->invokeAction(SubmitLoanApplication::class);

        $this->assertNull($this->traveler->getLastResponse()->dto());
    }

    /** @test */
    public function it_handles_missing_wisr_application_id(): void
    {
        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/`wisrApplicationId` is blank/');

        $this->invokeAction(SubmitLoanApplication::class);
    }

    /** @test */
    public function it_handles_a_failed_submit_loan_application(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_BAD_REQUEST),
        ]);

        $this->traveler->setWisrApplicationId('failed-wisr-application-id');

        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/^Wisr loan application was unsuccessful/');

        $this->invokeAction(SubmitLoanApplication::class);
    }
}

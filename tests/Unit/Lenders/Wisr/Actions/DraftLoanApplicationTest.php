<?php

namespace Tests\Unit\Lenders\Wisr\Actions;

use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\DraftLoanApplication;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use Illuminate\Http\Response;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Saloon;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Actions
 */
final class DraftLoanApplicationTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_successful_draft_loan_application(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_ACCEPTED),
        ]);

        $this->traveler->setWisrApplicationId('successful-draft-loan-wisr-application-id');
        $this->traveler->setWisrOfferId('successful-draft-loan-wisr-offer-id');

        $this->invokeAction(DraftLoanApplication::class);

        $this->assertNull($this->traveler->getLastResponse()->dto());
    }

    /** @test */
    public function it_handles_missing_wisr_application_id(): void
    {
        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/`wisrApplicationId` is blank/');

        $this->invokeAction(DraftLoanApplication::class);
    }

    /** @test */
    public function it_handles_missing_wisr_offer_id(): void
    {
        $this->traveler->setWisrApplicationId('wisr-application-id');

        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/`wisrOfferId` is blank/');

        $this->invokeAction(DraftLoanApplication::class);
    }

    /** @test */
    public function it_handles_a_failed_draft_loan_application(): void
    {
        Saloon::fake([
            MockResponse::make([], Response::HTTP_BAD_REQUEST),
        ]);

        $this->traveler->setWisrApplicationId('failed-draft-loan-wisr-application-id');
        $this->traveler->setWisrOfferId('failed-draft-loan-wisr-offer-id');

        $this->expectException(LoanApplicationException::class);
        $this->expectExceptionMessageMatches('/^Unable to draft Wisr loan application:/');

        $this->invokeAction(DraftLoanApplication::class);
    }
}

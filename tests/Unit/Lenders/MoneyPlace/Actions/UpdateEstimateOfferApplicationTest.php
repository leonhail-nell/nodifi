<?php

namespace Tests\Unit\Lenders\MoneyPlace\Actions;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\UpdateEstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\EstimateOfferException;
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
final class UpdateEstimateOfferApplicationTest extends ApplicationSubmission
{
    /** @test */
    public function it_handles_successful_estimate_offer_application(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/successful-update-estimate-offer-response'),
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->setMoneyPlaceApplicationId('84084a63-1f60-48ac-a08f-7aa429931484');

        $this->invokeAction(UpdateEstimateOfferApplication::class);

        $this->assertSame('84084a63-1f60-48ac-a08f-7aa429931484', $this->traveler->getMoneyPlaceApplicationId());
    }

    /** @test */
    public function it_handles_invalid_estimate_status(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/successful-failed-invalid-estimate-status'),
                Response::HTTP_OK
            ),
        ]);

        $this->traveler->setMoneyPlaceApplicationId('84084a63-1f60-48ac-a08f-7aa429931484');

        $this->expectException(EstimateOfferException::class);
        $this->expectExceptionMessageMatches('/Money Place Invalid Estimate Status/');

        $this->invokeAction(UpdateEstimateOfferApplication::class);
    }

    /** @test */
    public function it_handles_a_failed_estimate_offer(): void
    {
        Saloon::fake([
            MockResponse::make(
                $this->fixture('payloads/lender-integrations/money-place/failed-validation-error-estimate-offer-response'),
                Response::HTTP_BAD_REQUEST
            ),
        ]);

        $this->traveler->setMoneyPlaceApplicationId('84084a63-1f60-48ac-a08f-7aa429931484');

        $this->expectException(EstimateOfferException::class);
        $this->expectExceptionMessageMatches('/Unable to estimate Money Place offer/');

        $this->invokeAction(UpdateEstimateOfferApplication::class);
    }

    /** @test */
    public function it_handles_missing_estimate_id(): void
    {
        Saloon::fake([
            MockResponse::make(
                [],
                Response::HTTP_BAD_REQUEST
            ),
        ]);

        $this->expectException(EstimateOfferException::class);
        $this->expectExceptionMessageMatches('/Unable reprocess estimate. `estimateId` is blank./');

        $this->invokeAction(UpdateEstimateOfferApplication::class);
    }
}
